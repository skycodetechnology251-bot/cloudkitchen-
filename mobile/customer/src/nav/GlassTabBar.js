import React from 'react';
import { Pressable, Text, View } from 'react-native';
import Svg, { Circle, Path } from 'react-native-svg';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { Glass } from '../shared/ui';
import { C } from '../shared/theme';
import { useCart } from '../cart';

const LABEL = { Profile: 'Account' };
const ICONS = {
  Today: <Path d="M3 11 12 4l9 7v9h-6v-6H9v6H3z" />,
  Menu: <Path d="M4 11h16a8 8 0 0 1-16 0ZM12 3v4M8 5v2M16 5v2" />,
  Orders: <Path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6" />,
  Profile: <><Circle cx="12" cy="8" r="4" /><Path d="M4 21a8 8 0 0 1 16 0" /></>,
};

/** Floating frosted tab bar with a separate basket button. */
export default function GlassTabBar({ state, navigation }) {
  const insets = useSafeAreaInsets();
  const cart = useCart();
  return (
    <View style={{ position: 'absolute', left: 12, right: 12, bottom: Math.max(insets.bottom, 10) + 4, flexDirection: 'row', gap: 10, alignItems: 'center' }}>
      {/* Solid brand bar (concept): white icons, the current tab on a lighter pill. */}
      <View style={{ flex: 1, height: 66, borderRadius: 24, flexDirection: 'row', padding: 6, gap: 4, backgroundColor: C.teal, shadowColor: '#000', shadowOpacity: 0.18, shadowRadius: 14, shadowOffset: { width: 0, height: 8 }, elevation: 10 }}>
        {state.routes.map((route, i) => {
          const on = state.index === i;
          return (
            <Pressable key={route.key} accessibilityRole="tab" accessibilityState={{ selected: on }} accessibilityLabel={LABEL[route.name] || route.name}
              onPress={() => navigation.navigate(route.name)}
              style={{ flex: 1, borderRadius: 18, alignItems: 'center', justifyContent: 'center', backgroundColor: on ? 'rgba(255,255,255,0.18)' : 'transparent' }}>
              <Svg width={21} height={21} viewBox="0 0 24 24" fill="none" stroke={on ? '#fff' : 'rgba(255,255,255,0.75)'} strokeWidth={2}>{ICONS[route.name]}</Svg>
              <Text style={{ fontSize: 11, fontWeight: '800', color: on ? '#fff' : 'rgba(255,255,255,0.8)', marginTop: 2 }}>{LABEL[route.name] || route.name}</Text>
            </Pressable>
          );
        })}
      </View>
      <Pressable accessibilityRole="button" accessibilityLabel={`Basket, ${cart.count} items`} onPress={() => navigation.navigate('Checkout')}
        style={{ width: 62, height: 62, borderRadius: 31, alignItems: 'center', justifyContent: 'center', backgroundColor: '#1F8A4C', shadowColor: '#000', shadowOpacity: 0.18, shadowRadius: 14, shadowOffset: { width: 0, height: 8 }, elevation: 10 }}>
        <Svg width={24} height={24} viewBox="0 0 24 24" fill="none" stroke="#fff" strokeWidth={2}><Path d="M5 8h14l-1.5 12h-11z" /><Path d="M9 8V6a3 3 0 0 1 6 0v2" /></Svg>
        {cart.count > 0 ? <View style={{ position: 'absolute', top: 6, right: 6, minWidth: 20, height: 20, borderRadius: 10, backgroundColor: '#F4B400', alignItems: 'center', justifyContent: 'center', paddingHorizontal: 4 }}><Text style={{ color: C.ink, fontSize: 11, fontWeight: '800' }}>{cart.count}</Text></View> : null}
      </Pressable>
    </View>
  );
}
