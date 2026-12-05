import React, { useCallback, useMemo, useState } from 'react';
import { Alert, Image, Pressable, ScrollView, Text, TextInput, View } from 'react-native';
import { useFocusEffect } from '@react-navigation/native';
import { api, localToday, rupees } from '../shared/api';
import { BalanceBar, Glass, Muted, Rise, Stepper, Tag } from '../shared/ui';
import Icon from '../shared/Icons';
import Plate, { plateColors } from '../shared/Plate';
import { C } from '../shared/theme';
import { Screen } from './_Screen';
import { useCart } from '../cart';
import { useAuth } from '../auth';
import ContextBar from './_Context';

/** Green (veg) / red (non-veg) / amber (egg) food mark, as on Indian packaging. */
/** Action green: Add, Get OTP and Pay use the same colour everywhere. */
export const ACTION = '#1F8A4C';

export function DietMark({ diet }) {
  const c = diet === 'veg' ? '#1E8A5A' : diet === 'egg' ? '#C98A12' : '#A33';
  return <View accessibilityLabel={diet === 'veg' ? 'Vegetarian' : diet === 'egg' ? 'Contains egg' : 'Non-vegetarian'} style={{ width: 14, height: 14, borderRadius: 3, borderWidth: 1.6, borderColor: c, alignItems: 'center', justifyContent: 'center' }}><View style={{ width: 6, height: 6, borderRadius: 3, backgroundColor: c }} /></View>;
}

/** Add button that turns into − n + once in the basket. Warns before adding an allergen. */
export function AddButton({ item }) {
  const cart = useCart();
  const { guest, nudgeSignup } = useAuth();
  const q = cart.qty(item.daily_menu_id);
  // Guests can fill a basket; after the first dish a sheet invites them to sign up (once per session).
  const put = (it) => { cart.add(it); if (guest) setTimeout(nudgeSignup, 400); };
  const add = () => {
    if (cart.otherMeal(item) && !q) {
      Alert.alert('Start a new basket?', 'Your basket has a different meal. One order is for one meal (for example lunch or dinner). Start a new basket with this dish?', [{ text: 'Keep basket', style: 'cancel' }, { text: 'Start new basket', onPress: () => put(item) }]);
      return;
    }
    if (item.allergy_conflict && !q) {
      Alert.alert('Contains your allergen', `${item.dish.name} contains ${(item.dish.allergens || []).join(', ')}. Add it anyway?`, [{ text: 'Cancel', style: 'cancel' }, { text: 'Add anyway', style: 'destructive', onPress: () => put(item) }]);
    } else put(item);
  };
  if (item.status !== 'open') return <View style={{ height: 40, paddingHorizontal: 16, borderRadius: 999, borderWidth: 1, borderColor: 'rgba(18,48,42,0.12)', justifyContent: 'center' }}><Text style={{ color: C.muted, fontWeight: '700', fontSize: 13 }}>Sold out</Text></View>;
  if (!q) return <Pressable onPress={add} accessibilityRole="button" accessibilityLabel={`Add ${item.dish.name}`} hitSlop={4} style={{ height: 40, paddingHorizontal: 16, borderRadius: 999, backgroundColor: ACTION, flexDirection: 'row', alignItems: 'center', gap: 4 }}><Text style={{ color: '#fff', fontWeight: '800', fontSize: 14 }}>Add</Text><Text style={{ color: '#fff', fontWeight: '800', fontSize: 18, marginTop: -2 }}>+</Text></Pressable>;
  return <Stepper size={34} qty={q} max={item.available} onMinus={() => cart.remove(item.daily_menu_id)} onPlus={add} />;
}

/** A dish card: photo, name, short description, tags, price and Add. */
export function DishRow({ it, onOpen }) {
  const off = it.status !== 'open';
  const d = it.dish;
  return (
    <Pressable onPress={onOpen} accessibilityRole="button" accessibilityLabel={`${d.name}, ${rupees(it.price_paise)}${off ? ', sold out' : ''}`}>
      <View style={{ backgroundColor: '#fff', borderRadius: 22, padding: 12, flexDirection: 'row', gap: 12, borderWidth: 1, borderColor: 'rgba(18,48,42,0.07)', opacity: off ? 0.75 : 1 }}>
        {d.image_url
          ? <Image source={{ uri: d.image_url }} style={{ width: 96, height: 96, borderRadius: 18, backgroundColor: C.mint2 }} accessibilityIgnoresInvertColors />
          : <View style={{ width: 96, height: 96, borderRadius: 18, backgroundColor: '#F6F1E6', alignItems: 'center', justifyContent: 'center' }}><Plate size={84} {...plateColors(d)} /></View>}
        <View style={{ flex: 1, gap: 4 }}>
          <View style={{ flexDirection: 'row', alignItems: 'center', gap: 6 }}><DietMark diet={d.diet} /><Text style={{ flex: 1, fontWeight: '800', fontSize: 16, color: C.ink }} numberOfLines={1}>{d.name}</Text></View>
          {d.description ? <Text numberOfLines={2} style={{ fontSize: 13, color: C.muted, lineHeight: 18 }}>{d.description}</Text> : null}
          {d.reviewed || off || it.allergy_conflict ? (
            <View style={{ flexDirection: 'row', gap: 6, flexWrap: 'wrap' }}>
              {off ? <Tag label="Sold out" bg={C.bad} color={C.badInk} /> : null}
              {it.allergy_conflict ? <Tag label="Has your allergen" bg={C.bad} color={C.badInk} /> : null}
              {d.reviewed ? <Tag label="✓ Dietitian reviewed" /> : null}
            </View>
          ) : null}
          <View style={{ flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginTop: 'auto' }}>
            <Text style={{ fontSize: 17, fontWeight: '800', color: C.ink }}>{rupees(it.price_paise)}<Text style={{ fontSize: 12, color: C.muted, fontWeight: '700' }}>{d.kcal ? `  ·  ${d.kcal} kcal` : ''}{!off && it.available <= 5 ? `  ·  ${it.available} left` : ''}</Text></Text>
            <AddButton item={it} />
          </View>
        </View>
      </View>
    </Pressable>
  );
}

export default function MenuScreen({ navigation, route }) {
  const cart = useCart();
  const [data, setData] = useState(null);
  const [cat, setCat] = useState('All');
  const [q, setQ] = useState('');
  const [onlyMine, setOnlyMine] = useState(false);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');
  const [meals, setMeals] = useState([]);
  const [meal, setMeal] = useState(route?.params?.meal || 'lunch');

  const load = useCallback(async () => {
    if (!cart.kitchenId) { setError('Pick a delivery address on the Today tab to see the menu for your area.'); return; }
    setBusy(true); setError('');
    try {
      api('/meals', { query: { kitchen_id: cart.kitchenId } }).then(setMeals).catch(() => {});
      const m = await api('/menu', { query: { kitchen_id: cart.kitchenId, meal } });
      m.items = (m.items || []).map((i) => ({ ...i, meal: m.meal }));
      setData(m);
    } catch (e) { setError(e.message); } finally { setBusy(false); }
  }, [cart.kitchenId, meal]);
  React.useEffect(() => { if (route?.params?.meal) setMeal(route.params.meal); }, [route?.params?.meal]);
  useFocusEffect(useCallback(() => { load(); }, [load]));

  const items = data?.items || [];
  const cats = useMemo(() => ['All', ...new Set(items.map((i) => i.dish.category))], [data]);
  const shown = items.filter((i) => (cat === 'All' || i.dish.category === cat) && (!onlyMine || i.fits_preferences)
    && (!q || `${i.dish.name} ${i.dish.description || ''} ${i.dish.ingredients || ''}`.toLowerCase().includes(q.toLowerCase())));
  const sections = [...new Set(shown.map((i) => i.dish.category))].map((c) => ({ title: c, items: shown.filter((i) => i.dish.category === c) }));
  const d = data ? new Date(data.date + 'T00:00:00') : null;
  const when = d ? d.toLocaleDateString('en-IN', { weekday: 'short', day: 'numeric', month: 'short' }) : '';
  const cutoff = (data?.cutoff || items[0]?.cutoff || '10:45').slice(0, 5);

  return (
    <Screen refreshing={busy} onRefresh={load} gap={14}>
      <Rise index={0} style={{ flexDirection: 'row', alignItems: 'flex-start', justifyContent: 'space-between' }}>
        <View style={{ flex: 1 }}>
          <Text accessibilityRole="header" style={{ fontSize: 30, fontWeight: '800', color: C.ink, letterSpacing: -0.5 }}>Menu</Text>
          {data ? <Muted style={{ fontWeight: '600' }}>{data.date === localToday() ? 'Today · ' : ''}{when} · {data.meal_label || 'Lunch'}</Muted> : null}
        </View>
        <Tag label={`Order by ${cutoff}`} style={{ marginTop: 8, fontSize: 12 }} />
      </Rise>

      {cart.place?.address ? (
        <Rise index={0}>
          <ContextBar address={cart.place.address} kitchen={cart.place.kitchen} onAddress={() => navigation.navigate('Today')}
            changeKitchen={!!cart.place.many} onKitchen={() => navigation.navigate('Today', { pickBranch: Date.now() })} />
        </Rise>
      ) : null}

      {meals.length > 1 ? (
        <Rise index={1}>
          <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginHorizontal: -20 }} contentContainerStyle={{ gap: 10, paddingHorizontal: 20 }}>
            {meals.map((m) => {
              const on = m.key === meal;
              return (
                <Pressable key={m.key} onPress={() => { setCat('All'); setMeal(m.key); }} accessibilityRole="tab" accessibilityState={{ selected: on }}
                  style={{ minWidth: 104, paddingVertical: 10, paddingHorizontal: 14, borderRadius: 18, backgroundColor: on ? m.color : 'rgba(255,255,255,0.85)', borderWidth: on ? 0 : 1, borderColor: 'rgba(18,48,42,0.1)', gap: 2 }}>
                  <Text style={{ fontSize: 20 }}>{m.icon}</Text>
                  <Text style={{ fontWeight: '800', fontSize: 14, color: on ? '#fff' : C.ink }}>{m.label}</Text>
                  <Text style={{ fontSize: 11, fontWeight: '700', color: on ? 'rgba(255,255,255,0.95)' : C.muted }}>{m.dishes ? `Order by ${String(m.cutoff).slice(0, 5)}` : 'No menu yet'}</Text>
                  {m.dishes && m.slots?.length ? <Text style={{ fontSize: 11, fontWeight: '600', color: on ? 'rgba(255,255,255,0.85)' : C.muted }}>Arrives {String(m.slots[0]).split('-')[0]}–{String(m.slots[m.slots.length - 1]).split('-')[1]}</Text> : null}
                </Pressable>
              );
            })}
          </ScrollView>
        </Rise>
      ) : null}

      <Rise index={1}>
        <Glass style={{ flexDirection: 'row', alignItems: 'center', gap: 10, borderRadius: 999, paddingLeft: 16, paddingRight: 6, minHeight: 52 }}>
          <Icon name="search" size={18} color={C.muted} />
          <TextInput value={q} onChangeText={setQ} placeholder="Search dishes or ingredients" placeholderTextColor={C.muted} accessibilityLabel="Search dishes or ingredients" style={{ flex: 1, fontSize: 15, color: C.ink, minHeight: 48 }} returnKeyType="search" />
          <Pressable onPress={() => setOnlyMine(!onlyMine)} accessibilityRole="switch" accessibilityState={{ checked: onlyMine }} accessibilityLabel="Show only dishes that suit me" style={{ width: 40, height: 40, borderRadius: 20, alignItems: 'center', justifyContent: 'center', backgroundColor: onlyMine ? C.teal : 'rgba(18,48,42,0.06)' }}>
            <Icon name="filter" size={18} color={onlyMine ? '#fff' : C.ink} />
          </Pressable>
        </Glass>
      </Rise>
      {onlyMine ? <Muted style={{ marginTop: -6 }}>Showing dishes that suit your food preferences.</Muted> : null}

      <Rise index={2}>
        <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginHorizontal: -20 }} contentContainerStyle={{ gap: 8, paddingHorizontal: 20 }}>
          {cats.map((c) => (
            <Pressable key={c} onPress={() => setCat(c)} accessibilityRole="button" accessibilityState={{ selected: cat === c }} style={{ height: 42, paddingHorizontal: 16, borderRadius: 999, justifyContent: 'center', backgroundColor: cat === c ? C.teal : 'rgba(255,255,255,0.7)', borderWidth: cat === c ? 0 : 1, borderColor: 'rgba(18,48,42,0.08)' }}>
              <Text style={{ fontWeight: '800', fontSize: 14, color: cat === c ? '#fff' : C.ink }}>{c}</Text>
            </Pressable>
          ))}
        </ScrollView>
      </Rise>
      <View style={{ flexDirection: 'row', gap: 14, flexWrap: 'wrap' }} accessibilityLabel="Colour key: grains, protein, vegetables, dairy">
        {[['Grains', C.grains], ['Protein', C.protein], ['Vegetables', C.veg], ['Dairy', C.dairy]].map(([l, c]) => <View key={l} style={{ flexDirection: 'row', alignItems: 'center', gap: 5 }}><View style={{ width: 9, height: 9, borderRadius: 3, backgroundColor: c }} /><Text style={{ fontSize: 12, color: C.muted, fontWeight: '600' }}>{l}</Text></View>)}
      </View>

      {error ? <Glass style={{ padding: 16, borderRadius: 22 }}><Muted>{error}</Muted></Glass> : null}

      {sections.map((sec, si) => (
        <View key={sec.title} style={{ gap: 12 }}>
          <View style={{ flexDirection: 'row', justifyContent: 'space-between', alignItems: 'baseline', marginTop: 6 }}>
            <Text accessibilityRole="header" style={{ fontSize: 20, fontWeight: '800', color: C.ink }}>{sec.title}</Text>
            <Text style={{ fontSize: 12, fontWeight: '700', color: C.muted }}>{sec.items.length} item{sec.items.length === 1 ? '' : 's'}</Text>
          </View>
          {sec.items.map((it, i) => (
            <Rise key={it.daily_menu_id} index={Math.min(si * 3 + i, 8)}><DishRow it={it} onOpen={() => navigation.navigate('Dish', { item: it })} /></Rise>
          ))}
        </View>
      ))}
      {data && !items.length ? <Muted style={{ textAlign: 'center', marginTop: 20 }}>No {(data.meal_label || 'lunch').toLowerCase()} menu yet. Please check again later or pick another meal.</Muted> : null}
      {data && items.length > 0 && !shown.length ? <Muted style={{ textAlign: 'center', marginTop: 20 }}>No dishes match. Try another category or search.</Muted> : null}
    </Screen>
  );
}
