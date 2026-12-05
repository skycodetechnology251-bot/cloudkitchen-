import React from 'react';
import { Modal, Pressable, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { C } from '../shared/theme';
import Icon from '../shared/Icons';
import { useAuth } from '../auth';
import { useCart } from '../cart';

/** Bottom sheet that invites a guest to sign up, shown once after they add their first dish. */
export default function SignupSheet() {
  const { guest, signupSheet, setSignupSheet, askSignup, askLogin } = useAuth();
  const cart = useCart();
  const insets = useSafeAreaInsets();
  if (!guest) return null;
  const close = () => setSignupSheet(false);
  return (
    <Modal transparent visible={!!signupSheet} animationType="slide" onRequestClose={close}>
      <Pressable style={{ flex: 1, backgroundColor: 'rgba(10,30,24,0.45)' }} onPress={close} accessibilityLabel="Close" />
      <View style={{ backgroundColor: '#fff', borderTopLeftRadius: 28, borderTopRightRadius: 28, padding: 22, paddingBottom: 22 + insets.bottom, gap: 14 }}>
        <View style={{ alignSelf: 'center', width: 44, height: 5, borderRadius: 3, backgroundColor: 'rgba(18,48,42,0.15)' }} />
        <View style={{ flexDirection: 'row', alignItems: 'center', gap: 12 }}>
          <View style={{ width: 52, height: 52, borderRadius: 16, backgroundColor: '#E4F5E9', alignItems: 'center', justifyContent: 'center' }}><Icon name="check" size={26} color="#1F8A4C" /></View>
          <View style={{ flex: 1 }}>
            <Text accessibilityRole="header" style={{ fontSize: 21, fontWeight: '800', color: C.ink }}>Added to your basket</Text>
            <Text style={{ fontSize: 14, color: C.muted }}>{cart.count} item{cart.count === 1 ? '' : 's'} · sign up to place your order</Text>
          </View>
        </View>
        <View style={{ backgroundColor: '#F6F9F7', borderRadius: 18, padding: 14, gap: 8 }}>
          {['Pay and track your order to the door', 'Save your delivery addresses', 'Earn points and use your wallet'].map((t) => (
            <View key={t} style={{ flexDirection: 'row', gap: 10, alignItems: 'center' }}><Icon name="check" size={16} color="#1F8A4C" /><Text style={{ flex: 1, fontSize: 14, fontWeight: '600', color: C.ink }}>{t}</Text></View>
          ))}
        </View>
        <Pressable accessibilityRole="button" onPress={() => { close(); askSignup(); }} style={{ minHeight: 54, borderRadius: 999, backgroundColor: '#1F8A4C', alignItems: 'center', justifyContent: 'center' }}>
          <Text style={{ color: '#fff', fontWeight: '800', fontSize: 16 }}>Create free account</Text>
        </Pressable>
        <View style={{ flexDirection: 'row', gap: 10 }}>
          <Pressable accessibilityRole="button" onPress={() => { close(); askLogin(); }} style={{ flex: 1, minHeight: 48, borderRadius: 999, borderWidth: 1.5, borderColor: 'rgba(18,48,42,0.15)', alignItems: 'center', justifyContent: 'center' }}>
            <Text style={{ color: C.ink, fontWeight: '800' }}>Log in</Text>
          </Pressable>
          <Pressable accessibilityRole="button" onPress={close} style={{ flex: 1, minHeight: 48, borderRadius: 999, alignItems: 'center', justifyContent: 'center' }}>
            <Text style={{ color: C.muted, fontWeight: '800' }}>Keep browsing</Text>
          </Pressable>
        </View>
      </View>
    </Modal>
  );
}
