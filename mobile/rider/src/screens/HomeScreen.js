import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Alert, AppState, Pressable, Text, View } from 'react-native';
import * as Location from 'expo-location';
import { useFocusEffect } from '@react-navigation/native';
import { api, slotLabel } from '../shared/api';
import { Glass, IconBtn, Muted, Rise, Toggle } from '../shared/ui';
import Icon from '../shared/Icons';
import { Screen } from './_Screen';
import { useRider } from '../rider';
import { km, pts, R } from '../rt';

const rs = (p) => '₹' + Math.round((p || 0) / 100).toLocaleString('en-IN');

function Offer({ b, onDone }) {
  const [left, setLeft] = useState(b.offer_seconds_left ?? 45);
  const [busy, setBusy] = useState(false);
  useEffect(() => { const t = setInterval(() => setLeft((s) => Math.max(0, s - 1)), 1000); return () => clearInterval(t); }, []);
  useEffect(() => { if (left === 0) onDone(); }, [left]);
  const respond = async (accept) => {
    let msg = null;
    try { setBusy(true); await api(`/rider/batches/${b.id}/respond`, { method: 'POST', body: { accept } }); msg = accept ? `Batch ${b.code} accepted ✓ Go to ${b.kitchen?.name || 'the kitchen'} to pick up.` : `Batch ${b.code} declined. It goes to another rider.`; }
    catch (e) { Alert.alert('Could not respond', e.message); } finally { setBusy(false); onDone(msg); }
  };
  const areas = [...new Set(b.stops.map((s) => s.address?.area).filter(Boolean))].join(', ');
  const slot = b.stops.find((s) => s.slot)?.slot;
  return (
    <View style={{ backgroundColor: '#FFE9B0', borderRadius: 24, padding: 16, gap: 10 }}>
      <View style={{ flexDirection: 'row', alignItems: 'center', gap: 8 }}>
        <View style={{ flexDirection: 'row', alignItems: 'center', gap: 6, backgroundColor: '#FFD36B', paddingHorizontal: 10, paddingVertical: 5, borderRadius: 999 }}>
          <Icon name="bowl" size={14} color={R.ink} /><Text style={{ fontWeight: '800', fontSize: 12, color: R.ink }}>Incoming batch</Text>
        </View>
        <View style={{ flex: 1 }} />
        <Text accessibilityLiveRegion="polite" style={{ fontWeight: '800', fontSize: 12, color: '#fff', backgroundColor: R.ink, paddingHorizontal: 10, paddingVertical: 5, borderRadius: 999, overflow: 'hidden' }}>New · 0:{String(left).padStart(2, '0')}</Text>
      </View>
      <View>
        <Text style={{ fontSize: 24, fontWeight: '800', color: R.ink }}>Batch #{b.code}</Text>
        <Text style={{ fontSize: 15, color: R.ink, fontWeight: '600' }}>{b.stops.length} order{b.stops.length === 1 ? '' : 's'}  •  ~{km(pts(b)).toFixed(1)} km{slot ? `  •  ${slotLabel(slot)}` : ''}</Text>
      </View>
      <View style={{ backgroundColor: '#fff', borderRadius: 16, paddingHorizontal: 12 }}>
        <View style={{ flexDirection: 'row', gap: 10, alignItems: 'center', paddingVertical: 11, borderBottomWidth: 1, borderColor: 'rgba(19,50,79,0.08)' }}><Icon name="store" size={18} color={R.ink} /><Text style={{ flex: 1, fontSize: 15, color: R.ink }}>Pick up: <Text style={{ fontWeight: '800' }}>{b.kitchen?.name}</Text></Text></View>
        <View style={{ flexDirection: 'row', gap: 10, alignItems: 'center', paddingVertical: 11 }}><Icon name="pin" size={18} color={R.ink} /><Text style={{ flex: 1, fontSize: 15, color: R.ink }}>Deliver to: <Text style={{ fontWeight: '800' }}>{b.stops.length} location{b.stops.length === 1 ? '' : 's'}</Text>{areas ? ` · ${areas}` : ''}</Text></View>
      </View>
      {/* Accept is the one big action, low on the card; Reject sits apart below it. */}
      <Pressable onPress={() => respond(true)} disabled={busy} accessibilityRole="button" accessibilityLabel={`Accept batch ${b.code}`} style={{ minHeight: 56, borderRadius: 16, backgroundColor: R.blue, alignItems: 'center', justifyContent: 'center', marginTop: 2 }}>
        <Text style={{ fontWeight: '800', color: '#fff', fontSize: 18 }}>{busy ? 'Please wait…' : 'Accept batch'}</Text>
      </Pressable>
      <Pressable onPress={() => respond(false)} disabled={busy} accessibilityRole="button" accessibilityLabel={`Reject batch ${b.code}`} style={{ minHeight: 46, borderRadius: 16, backgroundColor: '#FFF7E0', alignItems: 'center', justifyContent: 'center' }}>
        <Text style={{ fontWeight: '700', color: R.ink, fontSize: 15 }}>Reject</Text>
      </Pressable>
    </View>
  );
}

function Stat({ label, value, note }) {
  return (
    <View style={{ flex: 1, borderRadius: 16, padding: 12, backgroundColor: '#EAF2FC' }}>
      <Text style={{ fontSize: 12, color: R.muted, fontWeight: '700' }}>{label}</Text>
      <Text style={{ fontSize: 22, fontWeight: '800', color: R.ink, marginTop: 2 }} numberOfLines={1} adjustsFontSizeToFit>{value}</Text>
      {note ? <Text style={{ fontSize: 11, color: R.muted, fontWeight: '600' }}>{note}</Text> : null}
    </View>
  );
}

export default function HomeScreen({ navigation }) {
  const { user } = useRider();
  const [data, setData] = useState(null);
  const [busy, setBusy] = useState(false);
  const [since, setSince] = useState(null);
  const [notice, setNotice] = useState(null); // clear confirmation after accept / decline
  const done = (msg) => { if (msg) { setNotice(msg); setTimeout(() => setNotice(null), 8000); } load(); };
  const watch = useRef(null);

  const load = useCallback(async () => { setBusy(true); try { setData(await api('/rider/today')); } catch (e) {} finally { setBusy(false); } }, []);
  useFocusEffect(useCallback(() => { load(); const t = setInterval(load, 15000); return () => clearInterval(t); }, [load]));

  /** Share location every ~30 s / 50 m while on duty and the app is open. */
  const startTracking = async () => {
    const { status } = await Location.requestForegroundPermissionsAsync();
    if (status !== 'granted') { Alert.alert('Location needed', 'Turn on location so the kitchen can assign deliveries near you.'); return false; }
    watch.current?.remove();
    watch.current = await Location.watchPositionAsync({ accuracy: Location.Accuracy.Balanced, timeInterval: 30000, distanceInterval: 50 },
      (p) => api('/rider/location', { method: 'POST', body: { lat: p.coords.latitude, lng: p.coords.longitude } }).catch(() => {}));
    setSince((s) => s || new Date());
    return true;
  };
  const stopTracking = () => { watch.current?.remove(); watch.current = null; setSince(null); };
  useEffect(() => { if (data?.on_duty && !watch.current) startTracking(); if (data && !data.on_duty) stopTracking(); }, [data?.on_duty]);
  useEffect(() => { const sub = AppState.addEventListener('change', (s) => { if (s === 'active') load(); }); return () => { sub.remove(); stopTracking(); }; }, []);

  const setDuty = async (v) => {
    if (v && !(await startTracking())) return;
    if (!v) stopTracking();
    try { await api('/rider/duty', { method: 'POST', body: { on_duty: v } }); load(); } catch (e) { Alert.alert('Could not update', e.message); }
  };

  const offers = (data?.batches || []).filter((b) => b.status === 'offered');
  const active = (data?.batches || []).filter((b) => ['accepted', 'picked_up'].includes(b.status));
  const stopsLeft = active.reduce((a, b) => a + b.stops.filter((s) => !['delivered', 'failed'].includes(s.status)).length, 0);
  const initials = (user?.name || '').split(' ').map((x) => x[0]).join('').slice(0, 2).toUpperCase();
  const kitchen = (data?.batches || [])[0]?.kitchen?.name;

  return (
    <Screen refreshing={busy} onRefresh={load}>
      <Rise index={0} style={{ flexDirection: 'row', alignItems: 'center', gap: 10 }}>
        <View style={{ width: 36, height: 36, borderRadius: 11, backgroundColor: R.blue, alignItems: 'center', justifyContent: 'center' }}><Icon name="bowl" size={20} color="#fff" /></View>
        <View style={{ flex: 1 }}>
          <Text style={{ fontSize: 19, fontWeight: '800', color: R.ink }}>Daily Table</Text>
          <Text style={{ fontSize: 12, color: R.muted, fontWeight: '600' }}>Hi {(user?.name || '').split(' ')[0]}{kitchen ? ` · ${kitchen}` : ''}</Text>
        </View>
        <Pressable onPress={() => navigation.navigate('Profile')} accessibilityRole="button" accessibilityLabel="My profile" style={{ width: 44, height: 44, borderRadius: 22, backgroundColor: R.badge, alignItems: 'center', justifyContent: 'center' }}><Text style={{ fontWeight: '800', color: R.badgeInk }}>{initials}</Text></Pressable>
      </Rise>

      <Rise index={1}>
        <Pressable onPress={() => setDuty(!data?.on_duty)} accessibilityRole="switch" accessibilityState={{ checked: !!data?.on_duty }} accessibilityLabel={data?.on_duty ? 'On duty. Tap to go off duty' : 'Off duty. Tap to go on duty'}
          style={{ backgroundColor: data?.on_duty ? R.ink : '#fff', borderRadius: 22, padding: 16, gap: 8, borderWidth: data?.on_duty ? 0 : 1.5, borderColor: 'rgba(19,50,79,0.12)' }}>
          <View style={{ flexDirection: 'row', alignItems: 'center' }}>
            <Text style={{ flex: 1, fontSize: 24, fontWeight: '800', color: data?.on_duty ? '#fff' : R.ink }}>{data?.on_duty ? 'On duty' : 'Off duty'}</Text>
            <View style={{ width: 58, height: 34, borderRadius: 17, backgroundColor: data?.on_duty ? '#4CC38A' : 'rgba(19,50,79,0.18)', padding: 3, alignItems: data?.on_duty ? 'flex-end' : 'flex-start' }}>
              <View style={{ width: 28, height: 28, borderRadius: 14, backgroundColor: '#fff' }} />
            </View>
          </View>
          <View style={{ flexDirection: 'row', alignItems: 'center', gap: 8 }}>
            <Icon name="pin" size={16} color={data?.on_duty ? '#9FE3C1' : R.muted} />
            <Text style={{ flex: 1, fontSize: 13, fontWeight: '600', color: data?.on_duty ? '#D6E6F7' : R.muted }}>
              {data?.on_duty ? `Sharing location with the kitchen while on duty (about every 30 s)${since ? ' · since ' + since.toLocaleTimeString('en-IN', { hour: 'numeric', minute: '2-digit' }).toUpperCase() : ''}` : 'You get delivery batches only while on duty. Location is not shared now.'}
            </Text>
          </View>
        </Pressable>
      </Rise>

      {notice ? (
        <View accessibilityLiveRegion="polite" style={{ backgroundColor: '#E3F5EC', borderRadius: 18, padding: 14, flexDirection: 'row', gap: 10, alignItems: 'center', borderWidth: 1.5, borderColor: '#9FD9BC' }}>
          <Icon name="check" size={22} color={R.green} /><Text style={{ flex: 1, color: '#0F4D2C', fontWeight: '800', fontSize: 15 }}>{notice}</Text>
        </View>
      ) : null}

      {offers.map((b) => <Rise key={b.id} index={2}><Offer b={b} onDone={done} /></Rise>)}

      {active.map((b, i) => (
        <Rise key={b.id} index={3 + i}>
          <Pressable onPress={() => (b.status === 'accepted' ? navigation.navigate('Pickup', { id: b.id }) : navigation.navigate('Route'))} accessibilityRole="button" accessibilityLabel={`Batch ${b.code}`}>
            <Glass style={{ borderRadius: 24, padding: 16, gap: 6, borderWidth: 2, borderColor: R.blue }}>
              <Text style={{ fontSize: 12, fontWeight: '800', color: R.blue, letterSpacing: 0.6 }}>{b.status === 'accepted' ? `BATCH ${b.code} · GO TO KITCHEN` : `BATCH ${b.code} · OUT FOR DELIVERY`}</Text>
              <Text style={{ fontSize: 20, fontWeight: '800', color: R.ink }}>{b.status === 'accepted' ? `Pick up at ${b.kitchen?.name}` : `${b.stops.filter((s) => s.status === 'delivered').length} of ${b.stops.length} delivered`}</Text>
              <Text style={{ color: R.blue, fontWeight: '800' }}>{b.status === 'accepted' ? 'Open pickup checklist ›' : 'Open route ›'}</Text>
            </Glass>
          </Pressable>
        </Rise>
      ))}

      <Rise index={5}>
        <Glass style={{ borderRadius: 22, padding: 14, gap: 10 }}>
          <Text accessibilityRole="header" style={{ fontSize: 17, fontWeight: '800', color: R.ink }}>{data?.earnings ? 'My earnings' : 'My deliveries'}</Text>
          <View style={{ flexDirection: 'row', gap: 10 }}>
            <Stat label="Today" value={data?.earnings ? rs(data.earnings.today_paise) : data?.delivered_today ?? 0} note={data?.earnings ? `${data?.delivered_today ?? 0} delivered` : 'delivered'} />
            <Stat label="This week" value={data?.earnings ? rs(data.earnings.week_paise) : data?.delivered_week ?? 0} note={data?.earnings ? `${data?.delivered_week ?? 0} delivered` : 'delivered'} />
            <Stat label="Stops left" value={stopsLeft} note="right now" />
          </View>
          {data?.earnings ? <Muted style={{ fontSize: 12 }}>Delivery pay at {rs(data.earnings.per_delivery_paise)} a delivery. A monthly salary, if you have one, is paid separately.</Muted> : null}
        </Glass>
      </Rise>

      {data && !offers.length && !active.length ? <Glass style={{ padding: 20, alignItems: 'center', gap: 6, borderRadius: 24 }}><Text style={{ fontSize: 30 }}>🍱</Text><Text style={{ fontSize: 17, fontWeight: '800', color: R.ink }}>No batches right now</Text><Muted style={{ textAlign: 'center' }}>{data.on_duty ? 'Stay near the kitchen around noon. New batches show up here with a sound.' : 'Go on duty to start.'}</Muted></Glass> : null}
      <Muted style={{ fontSize: 12 }}>You only see addresses and handling notes for orders assigned to you. Customer health details are never shared.</Muted>
    </Screen>
  );
}
