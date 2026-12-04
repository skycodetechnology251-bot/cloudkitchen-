import React from 'react';
import { Pressable, Text, View } from 'react-native';
import { C } from '../shared/theme';
import { Glass } from '../shared/ui';
import Icon from '../shared/Icons';

/**
 * Where the food goes and which kitchen cooks it, as one control. The branch decides the menu, prices,
 * cut-offs and slots, so it is shown on Home, Menu and Checkout.
 */
export default function ContextBar({ address, kitchen, onAddress, onKitchen, changeKitchen = false, busy = false }) {
  const Row = ({ icon, label, value, action, onPress, a11y, last }) => (
    <Pressable onPress={onPress} disabled={!onPress} accessibilityRole={onPress ? 'button' : undefined} accessibilityLabel={a11y}
      style={{ flexDirection: 'row', alignItems: 'center', gap: 12, paddingVertical: 10, minHeight: 52, borderBottomWidth: last ? 0 : 1, borderColor: 'rgba(18,48,42,0.08)' }}>
      <View style={{ width: 34, height: 34, borderRadius: 11, backgroundColor: C.mint2, alignItems: 'center', justifyContent: 'center' }}><Icon name={icon} size={18} color={C.teal} /></View>
      <View style={{ flex: 1 }}>
        <Text style={{ fontSize: 12, color: C.muted, fontWeight: '700' }}>{label}</Text>
        <Text style={{ fontSize: 15, color: C.ink, fontWeight: '800' }} numberOfLines={1}>{value}</Text>
      </View>
      {action ? <Text style={{ color: C.teal, fontWeight: '800', fontSize: 14 }}>{action}</Text> : onPress ? <Icon name="right" size={16} color={C.muted} /> : null}
    </Pressable>
  );
  return (
    <Glass style={{ borderRadius: 20, paddingHorizontal: 14, paddingVertical: 2 }}>
      <Row icon="pin" label="Deliver to" value={address || 'Add a delivery address'} onPress={onAddress} a11y={`Deliver to ${address || 'no address yet'}. Change address`} last={!kitchen && !busy} />
      {kitchen || busy ? (
        <Row icon="store" label="From" value={busy ? 'Finding the nearest kitchen…' : kitchen} action={changeKitchen && !busy ? 'Change' : null}
          onPress={changeKitchen && !busy ? onKitchen : undefined} a11y={busy ? 'Finding the nearest kitchen' : `Cooked by ${kitchen}${changeKitchen ? '. Change branch' : ''}`} last />
      ) : null}
    </Glass>
  );
}
