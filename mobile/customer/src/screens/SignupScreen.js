import React, { useEffect, useState } from 'react';
import { Linking, Platform, Pressable, Text, TextInput, View } from 'react-native';
import { api, BASE } from '../shared/api';
import { Btn, Glass, Muted, Rise } from '../shared/ui';
import Icon from '../shared/Icons';
import { C } from '../shared/theme';
import { Screen } from './_Screen';
import { useAuth } from '../auth';
import { EmailForm } from './LoginScreen';

const GREEN = '#1F8A4C';

/** Create an account: name + mobile, then the SMS code. Email + password when the site has no SMS set up. */
export default function SignupScreen({ navigation }) {
  const { signIn, skip } = useAuth();
  const [info, setInfo] = useState(null);
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [error, setError] = useState('');
  const [busy, setBusy] = useState(false);
  const [focus, setFocus] = useState(null);
  useEffect(() => { api('/app/login-screen').then(setInfo).catch(() => setInfo({})); }, []);
  const smsOn = info ? info.sms !== false : true;
  const points = info?.signup_points;

  const send = async () => {
    setError('');
    if (name.trim().length < 2) return setError('Please enter your name.');
    if (!/^[6-9]\d{9}$/.test(phone)) return setError('Enter a 10-digit Indian mobile number.');
    try {
      setBusy(true);
      await api('/auth/otp/request', { method: 'POST', body: { phone } });
      navigation.navigate('Otp', { phone, name: name.trim(), signup: true });
    } catch (e) { setError(e.message); } finally { setBusy(false); }
  };

  const field = (key) => ({
    onFocus: () => setFocus(key), onBlur: () => setFocus(null),
    style: { minHeight: 56, borderRadius: 16, borderWidth: 2, borderColor: focus === key ? GREEN : '#E1E8E5', backgroundColor: '#F7FAF8', paddingHorizontal: 16, fontSize: 17, fontWeight: '700', color: C.ink },
  });
  const pretty = phone.length > 5 ? phone.slice(0, 5) + ' ' + phone.slice(5) : phone;

  return (
    <Screen>
      <Rise index={0} style={{ flexDirection: 'row', alignItems: 'center', gap: 10 }}>
        <Pressable onPress={() => (navigation.canGoBack() ? navigation.goBack() : navigation.navigate('Login'))} accessibilityRole="button" accessibilityLabel="Back" hitSlop={8}
          style={{ width: 44, height: 44, borderRadius: 22, backgroundColor: '#fff', borderWidth: 1, borderColor: 'rgba(18,48,42,0.1)', alignItems: 'center', justifyContent: 'center' }}><Icon name="back" size={20} color={C.ink} /></Pressable>
        <View style={{ flex: 1 }} />
        <Pressable onPress={skip} accessibilityRole="button" accessibilityLabel="Skip for now and look around" hitSlop={8}><Text style={{ color: '#14603A', fontWeight: '800' }}>Skip</Text></Pressable>
      </Rise>

      <Rise index={0}>
        <Text accessibilityRole="header" style={{ fontSize: 30, fontWeight: '800', color: C.ink, letterSpacing: -0.4 }}>Create your account</Text>
        <Muted style={{ fontSize: 15, marginTop: 4 }}>It's free and takes under a minute.</Muted>
      </Rise>

      <Rise index={1}>
        <View style={{ backgroundColor: '#E4F5E9', borderRadius: 20, padding: 14, gap: 10 }}>
          {[
            ['bowl', 'Order breakfast, lunch, snacks and dinner'],
            ['pin', 'Save your home and office addresses'],
            ['clock', 'Track every order to your door'],
            ['heart', points ? `Get ${points} points to start, plus a wallet` : 'Wallet, points and your food preferences'],
          ].map(([ic, t]) => (
            <View key={t} style={{ flexDirection: 'row', alignItems: 'center', gap: 10 }}>
              <View style={{ width: 30, height: 30, borderRadius: 10, backgroundColor: '#fff', alignItems: 'center', justifyContent: 'center' }}><Icon name={ic} size={16} color={GREEN} /></View>
              <Text style={{ flex: 1, fontSize: 14, fontWeight: '700', color: '#0F4D2C' }}>{t}</Text>
            </View>
          ))}
        </View>
      </Rise>

      <Rise index={2}>
        {smsOn ? (
          <Glass style={{ borderRadius: 24, padding: 18, gap: 12 }}>
            <View style={{ gap: 6 }}>
              <Text style={{ fontSize: 13, fontWeight: '800', color: C.muted }}>Your name</Text>
              <TextInput value={name} onChangeText={setName} placeholder="e.g. Priya" placeholderTextColor="#9AACA5" autoComplete="name" textContentType="name" autoCapitalize="words" returnKeyType="next" accessibilityLabel="Your name" {...field('name')} />
            </View>
            <View style={{ gap: 6 }}>
              <Text style={{ fontSize: 13, fontWeight: '800', color: C.muted }}>Mobile number (for delivery)</Text>
              <View style={{ flexDirection: 'row', alignItems: 'stretch', minHeight: 56, borderRadius: 16, borderWidth: 2, borderColor: focus === 'phone' ? GREEN : '#E1E8E5', backgroundColor: '#F7FAF8', overflow: 'hidden' }}>
                <View style={{ paddingHorizontal: 14, justifyContent: 'center', borderRightWidth: 1, borderRightColor: '#E1E8E5' }}><Text style={{ fontSize: 17, fontWeight: '800', color: C.ink }}>🇮🇳 +91</Text></View>
                <TextInput value={pretty} onChangeText={(t) => setPhone(t.replace(/\D/g, '').slice(0, 10))} onFocus={() => setFocus('phone')} onBlur={() => setFocus(null)} onSubmitEditing={send}
                  keyboardType="number-pad" placeholder="98410 23456" placeholderTextColor="#9AACA5" autoComplete="tel" textContentType="telephoneNumber" accessibilityLabel="Mobile number"
                  style={{ flex: 1, paddingHorizontal: 14, fontSize: 18, fontWeight: '700', letterSpacing: 1, color: C.ink }} />
              </View>
            </View>
            <Text accessibilityLiveRegion="polite" style={{ fontSize: 13, color: error ? C.badInk : C.muted, fontWeight: error ? '700' : '500' }}>{error || "We'll send a 6-digit code to check it's your number."}</Text>
            <Btn title={busy ? 'Sending code…' : 'Create account'} onPress={send} disabled={busy} accent={GREEN} />
          </Glass>
        ) : (
          <Glass style={{ borderRadius: 24, padding: 18 }}>
            <EmailForm signIn={signIn} smsOn={false} initialTab="signup" />
          </Glass>
        )}
      </Rise>

      <Rise index={3} style={{ gap: 12, alignItems: 'center' }}>
        <Pressable onPress={() => navigation.navigate('Login')} accessibilityRole="button" hitSlop={8} style={{ padding: 6 }}>
          <Text style={{ fontSize: 15, color: C.ink }}>Already have an account? <Text style={{ color: '#14603A', fontWeight: '800' }}>Log in</Text></Text>
        </Pressable>
        <Text style={{ textAlign: 'center', fontSize: 12, color: C.muted, lineHeight: 18 }}>
          By creating an account you agree to our{' '}
          <Text style={{ textDecorationLine: 'underline', color: C.ink }} onPress={() => Linking.openURL(BASE + '/terms')}>Terms</Text> and{' '}
          <Text style={{ textDecorationLine: 'underline', color: C.ink }} onPress={() => Linking.openURL(BASE + '/privacy')}>Privacy policy</Text>.
        </Text>
      </Rise>
    </Screen>
  );
}
