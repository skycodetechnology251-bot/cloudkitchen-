@extends('layouts.site')
@push('head')
<link rel="preload" as="image" href="{{ asset('images/app/home.webp') }}">
@endpush
@section('content')
@php
  $live = $zones->where('status', 'live')->pluck('name');
  $marquee = $menuNames;
  if ($marquee->count() < 5) {
      $marquee = collect(['Millet meals', 'Sambar rice & poriyal', 'Lemon & curd rice', 'Chickpea sundal', 'Ragi malt', 'Seasonal fruit cup', 'Neer mor', 'Bisi bele bath']);
  }
  $android = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg>';
  $features = [
    ['meal.webp', 'Meal details screen: plate breakdown into grains, dal, vegetables and curd with nutrition', 'KNOW YOUR FOOD', 'See exactly what\'s on the leaf', ['Every dish lists its ingredients, portion and declared allergens. Allergy conflicts are flagged clearly before you add to basket.', 'Optional food preferences help us suggest meals reviewed by a dietitian — you can always browse the full menu.'], 'leaf', '#E4F5E9'],
    ['checkout.webp', 'Checkout screen: address, delivery time, price with taxes and pay from wallet plus UPI', 'NO SURPRISES', 'The full price before you pay', ['Meal, delivery fee and taxes shown upfront. Choose your slot, pay by UPI or card, and see the cancellation cut-off right there.', 'If a payment goes wrong, you are never charged twice — and refunds are tracked in the app.'], 'carrot', '#FFEBDD'],
    ['tracking.webp', 'Order tracking screen: arriving 12 to 1 PM, rider details, delivery code and order status', 'KITCHEN TO DOOR', 'Follow your lunch all the way', ['See when your meal is cooking, packed and picked up. Call your rider through the app and hand over with a one-time delivery code.', 'Something missing or late? Raise it from the order and support sees everything instantly.'], 'beet', '#F8E5EF'],
    ['wallet.webp', 'Wallet screen: balance, lunches covered, top-up amounts and low-balance reminder settings', 'WALLET', 'Top up once, eat every day', ['Add ₹500 to ₹3,000 and each lunch is paid from your wallet in one tap. The app shows how many lunches your balance covers.', 'Before it runs low you get a reminder, and top-ups of ₹2,000 or more earn bonus reward points.'], 'turmeric', '#FFF5D6'],
    ['addresses.webp', 'Delivery addresses screen: saved home, work and family addresses, with the current one picked automatically', 'YOUR ADDRESSES', 'It knows where you are', ['Save home, work and family addresses with a pin on the map, plus flat, street, landmark and pincode for the rider.', 'When you are at one of your saved places, the app picks that address for you automatically.'], 'tomato', '#FDE6E4'],
    ['menu.webp', 'Full menu screen: meals, bowls and sides with balance bars, calories, prices and add buttons', 'THE FULL MENU', 'Every dish, every day, in one list', ['Browse the whole day\'s menu by meals, bowls, sides and drinks. Each dish shows its balance of grains, protein, vegetables and dairy, its calories and price.', 'Sold-out dishes are marked clearly, and the menu always shows when ordering closes.'], 'lime', '#F0F8E2'],
  ];
  $numColor = ['leaf' => '#1F8A4C', 'carrot' => '#F2711C', 'beet' => '#9C2A6B', 'turmeric' => '#E0A100', 'tomato' => '#E0433B', 'lime' => '#6FA62C'];
  $faq = [
    ['Will saying “Yes” at 10 AM charge me?', 'No. Yes only opens today\'s menu. You are charged only when you check out and pay.', '#1F8A4C'],
    ['Do I need a subscription?', 'No. Order single meals whenever you like. Meal plans come later and will always be optional.', '#F2711C'],
    ['Can I cancel an order?', 'Yes, free until the cut-off shown at checkout. After cooking starts, our support team will help.', '#E0433B'],
    ['How does the wallet work?', 'Top up any amount from ₹100 by UPI or card. Each lunch is paid from the wallet first; if it runs short, the rest goes to UPI or card. The app shows how many lunches your balance covers and reminds you before it runs low. Refunds can come back to the wallet instantly.', '#F4B400'],
    ['Who is the dietitian and what do they do?', 'The dietitian on our team reviews every recipe before it is marked “Dietitian-reviewed”: ingredients, portion, calories, protein, carbs, fat, fibre, salt and allergens. They also mark which dishes suit needs like diabetes or high blood pressure. If a recipe changes, it is reviewed again.', '#8CC63F'],
    ['Will the dietitian give me personal medical advice?', 'No. The dietitian reviews our recipes and the suggestions in the app so you can choose balanced meals. For any health condition, please follow your own doctor\'s advice.', '#1F8A4C'],
    ['How does the wellness coach work?', 'In the app, log glasses of water and your workouts (or tap the buttons on the reminders). If you switch the coach on, it looks at your last two weeks, tells you when you are behind on water, motivates your daily workout and suggests dishes from the menu for before and after exercise. It is off until you turn it on, and turning it off deletes that data.', '#2F80ED'],
    ['Do the reminders work on my smartwatch?', 'Yes. Water and workout reminders appear on Wear OS watches (Galaxy Watch, Pixel Watch and others) and on Apple Watch, with buttons to log a glass or a 20-minute workout right from your wrist.', '#F2711C'],
    ['Do I get a GST invoice?', 'Yes. Every paid order gets a proper GST invoice in the app, and the counter gives a printed receipt.', '#9C2A6B'],
    ['Is there an iPhone app?', $seo['ios_url'] ? 'Yes. Daily Table is on the App Store and Google Play.' : "We're starting with Android. iPhone is planned for a later release.", '#8CC63F'],
  ];
@endphp

{{-- HERO --}}
<section class="hero">
  <div class="s-wrap">
    <div class="hero-copy rise">
      <span class="s-kicker k-leaf" style="align-self:flex-start">🌿 Chennai's neighbourhood kitchen</span>
      <h1>Fresh lunch,<br>sorted by <span class="squiggle">10 AM.</span></h1>
      <p>Home-style breakfast, lunch, break-time snacks and dinner, cooked fresh in a kitchen near you. Order in the app before the cut-off and it arrives in the slot you choose.</p>
      <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center">
        <a href="{{ $seo['android_url'] ?: '#download' }}" class="s-btn leaf big">Order lunch now <span aria-hidden="true">→</span></a>
        <a href="#menu" class="s-btn line big">See today's menu</a>
      </div>
      <ul class="proof" aria-label="Why Daily Table">
        <li><span class="pf-i" style="background:var(--leaf-l)">🌿</span><span><b>Cooked fresh daily</b>in your neighbourhood kitchen</span></li>
        <li><span class="pf-i" style="background:var(--beet-l)">🩺</span><span><b>Dietitian-reviewed</b>calories &amp; allergens shown</span></li>
        <li><span class="pf-i" style="background:var(--turmeric-l)">🛵</span><span><b>Your delivery slot</b>pick it at checkout</span></li>
      </ul>
      {{-- Do we deliver to you? (first scroll) --}}
      <form class="svc-check" method="get" action="{{ url('/') }}" onsubmit="var v=this.area.value; if(v){ location.href=v; } else { location.hash='areas'; } return false;">
        <label for="svc-area"><b>📍 Do we deliver to you?</b></label>
        <div class="svc-row">
          <select id="svc-area" name="area">
            @foreach($zones->where('status', 'live') as $z)<option value="{{ route('area', $z) }}">{{ $z->name }}</option>@endforeach
            <option value="">My area isn't listed</option>
          </select>
          <button class="s-btn dark" style="height:48px">Check</button>
        </div>
        <small>Now serving {{ $live->join(', ') ?: 'Chennai' }}{{ $seo['ios_url'] ? '' : ' · iPhone app later' }}</small>
      </form>
    </div>
    <div class="hero-photo">
      @if($hero)
        <img src="{{ $hero }}" alt="A fresh Daily Table meal" width="900" height="900" fetchpriority="high">
      @else
        {{-- Drawn thali until a food photo is added in Admin → Branding --}}
        <svg viewBox="0 0 520 520" role="img" aria-label="A home-style thali: rice, dal, curry, curd, roti and salad">
          <defs><radialGradient id="pl" cx="50%" cy="45%" r="60%"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#EDE6D6"/></radialGradient></defs>
          <ellipse cx="270" cy="300" rx="235" ry="205" fill="#C9B79A" opacity=".35"/>
          <circle cx="260" cy="270" r="225" fill="url(#pl)" stroke="#D9CDB6" stroke-width="6"/>
          <circle cx="260" cy="270" r="190" fill="none" stroke="#E6DCC8" stroke-width="3"/>
          <path d="M170 300c-10-60 40-110 100-105s95 55 80 105c-40 25-140 25-180 0Z" fill="#FFFBF0" stroke="#E3D6BB" stroke-width="3"/>
          <g fill="#EFE5CF">@for($i = 0; $i < 18; $i++)<ellipse cx="{{ 185 + ($i * 37) % 150 }}" cy="{{ 245 + ($i * 23) % 50 }}" rx="7" ry="3" transform="rotate({{ ($i * 40) % 180 }} {{ 185 + ($i * 37) % 150 }} {{ 245 + ($i * 23) % 50 }})"/>@endfor</g>
          <circle cx="345" cy="160" r="58" fill="#B7793A"/><circle cx="345" cy="160" r="48" fill="#F2B233"/><circle cx="330" cy="150" r="6" fill="#7BB342"/><circle cx="355" cy="170" r="5" fill="#7BB342"/>
          <circle cx="400" cy="290" r="56" fill="#9A5A2B"/><circle cx="400" cy="290" r="46" fill="#D9542B"/><rect x="380" y="275" width="14" height="14" rx="3" fill="#F6E6C8"/><rect x="405" y="292" width="13" height="13" rx="3" fill="#F6E6C8"/><circle cx="398" cy="305" r="4" fill="#6FA62C"/>
          <circle cx="330" cy="405" r="50" fill="#B9B2A3"/><circle cx="330" cy="405" r="41" fill="#FFFDF7"/><circle cx="318" cy="398" r="4" fill="#7BB342"/><circle cx="340" cy="412" r="3" fill="#7BB342"/>
          <path d="M70 230c40-50 130-40 150 10-20 70-120 80-150-10Z" fill="#E8B86A"/><path d="M85 228c35-35 100-28 118 8" fill="none" stroke="#C98D3D" stroke-width="3" stroke-dasharray="4 8"/>
          <g transform="translate(160 395)"><ellipse rx="52" ry="30" fill="#7BB342"/><circle cx="-18" cy="-6" r="12" fill="none" stroke="#C2185B" stroke-width="5"/><circle cx="12" cy="4" r="10" fill="none" stroke="#C2185B" stroke-width="5"/><circle cx="26" cy="-10" r="9" fill="#E8F5D0" stroke="#7BB342" stroke-width="2"/></g>
          <path d="M440 120c20-30 50-30 60-10-25 5-40 15-60 10Z" fill="#7BB342"/><path d="M450 95c10-25 40-30 50-15-20 8-32 18-50 15Z" fill="#8CC63F"/>
        </svg>
      @endif
      <div class="float-card fc1"><i style="background:linear-gradient(135deg,var(--lime),var(--leaf))">🥗</i><span>Balanced plate<small>grains · protein · veg · curd</small></span></div>
      <div class="float-card fc2"><i style="background:linear-gradient(135deg,var(--turmeric),var(--carrot))">🛵</i><span>Your delivery slot<small>picked at checkout</small></span></div>
    </div>
  </div>
</section>

{{-- Food marquee --}}
<div class="marq" aria-hidden="true"><div>
  @for($i = 0; $i < 2; $i++)<span>@foreach($marquee as $name)<span>{{ $name }}</span><em>✿</em>@endforeach</span>@endfor
</div></div>

{{-- Explore our meals: photo cards (concept) + when each meal arrives --}}
<section class="meals-strip" aria-labelledby="meals-h">
  <div class="s-wrap">
    <div class="ms-head"><div><h2 id="meals-h" class="ul">Explore our meals</h2><p>Wholesome, homely meals for every part of your day.</p></div><a href="#menu" class="ms-link">See each kitchen's menu →</a></div>
    @if($cats)
      <div class="cat-grid">
        @foreach($cats as $i => $c)
          @php $tint = ['#E4F5E9', '#FFF5D6', '#FFEBDD', '#F8E5EF'][$i % 4]; @endphp
          <a href="#menu" class="cat-card">
            <span class="cat-img" style="background-color:{{ $tint }}{{ $c['image'] ? ";background-image:url('".$c['image']."')" : '' }}">@unless($c['image'])<span aria-hidden="true">{{ ['🍛', '🥘', '🍲', '🥗'][$i % 4] }}</span>@endunless</span>
            <span class="cat-body" style="background:{{ $tint }}"><b>{{ $c['name'] }}</b><small>{{ \Illuminate\Support\Str::limit($c['sample'], 48) }}</small><span class="cat-go" aria-hidden="true">›</span></span>
          </a>
        @endforeach
      </div>
    @endif
    <div class="ms-times" aria-label="Delivery times">
      @foreach(\App\Support\Meals::enabled() as $mk => $m)
        @php
          $cut = \Carbon\Carbon::createFromFormat('H:i', $m['cutoff'])->format('g:i A');
          $from = \Carbon\Carbon::createFromFormat('H:i', explode('-', $m['slots'][0])[0])->format('g:i A');
          $to = \Carbon\Carbon::createFromFormat('H:i', explode('-', $m['slots'][count($m['slots']) - 1])[1])->format('g:i A');
        @endphp
        <span class="ms-t" style="--mc:{{ $m['color'] }}"><i aria-hidden="true">{{ $m['icon'] }}</i><b>{{ $m['label'] }}</b> {{ $from }} – {{ $to }} <small>· order by {{ $cut }}</small></span>
      @endforeach
    </div>
  </div>
</section>

{{-- IDEA --}}
<section class="s-sec" id="idea">
  <div class="s-wrap">
    <div style="max-width:780px">
      <span class="s-kicker k-carrot">The idea</span>
      <h2 class="s-h2">A neighbourhood kitchen that feeds you like home — every working day.</h2>
    </div>
    <div class="cards" style="margin-top:36px">
      <div class="c tomato">
        <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 9.5a3 3 0 1 1 3.5 3c-.5.2-.5.8-.5 1.5M12 17v.5"/></svg></span>
        <h3>The everyday problem</h3>
        <p class="mut">Deciding lunch every day is tiring. Delivery apps mean scrolling restaurants, guessing portions and waiting on unpredictable times.</p>
      </div>
      <div class="c leaf">
        <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg></span>
        <h3>Our answer</h3>
        <p>One fresh daily menu from a kitchen near you, clear ingredients and portions, a fixed delivery window, and real people on support.</p>
      </div>
      <div class="c turmeric">
        <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><circle cx="17" cy="9" r="2.5"/><path d="M2 20a7 7 0 0 1 14 0M15 20a5 5 0 0 1 7-4.5"/></svg></span>
        <h3>Made for</h3>
        <p class="mut">Office workers, apartment families and elderly parents who want dependable, home-style food without the daily hassle.</p>
      </div>
    </div>
  </div>
</section>

{{-- HEALTHY PLATE --}}
<section id="plate" style="padding:0 0 88px">
  <div class="s-wrap">
    <div class="plate-sec">
      <div style="flex:0 0 auto;margin:0 auto"><div class="plate" role="img" aria-label="Example balanced plate: grains, protein, vegetables and dairy"><span>Balanced<br>plate<small>example</small></span></div></div>
      <div style="flex:1 1 420px;min-width:0">
        <span class="s-kicker k-lime">🥗 Eat well, every day</span>
        <h2 class="s-h2">Know what's on your plate</h2>
        <p class="s-lead">Every dish in the app shows its balance of grains, protein, vegetables and dairy, with calories, ingredients and allergens. Recipes and nutrition labels are checked by a dietitian before they go on the menu.</p>
        <div class="legend4">
          <div><i style="background:var(--turmeric)"></i><span><b>Grains &amp; millets</b><small>rice, millet, ragi for steady energy</small></span></div>
          <div><i style="background:var(--carrot)"></i><span><b>Protein</b><small>dal, sambar, sundal, egg or chicken</small></span></div>
          <div><i style="background:var(--leaf)"></i><span><b>Vegetables</b><small>poriyal, kootu and seasonal greens</small></span></div>
          <div><i style="background:#7FB8E8"></i><span><b>Dairy</b><small>curd and buttermilk to finish</small></span></div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- DIETITIAN --}}
<section class="s-sec" id="dietitian" style="background:linear-gradient(180deg,#F0F8E2 0%,#FFF9EF 100%)">
  <div class="s-wrap">
    <div class="diet">
      <div>
        <span class="s-kicker k-lime">🩺 Our dietitian</span>
        <h2 class="s-h2">A dietitian checks every dish before it reaches you</h2>
        <p class="s-lead">Before a dish is marked <span class="badge-rev">✓ Dietitian-reviewed</span>, our dietitian goes through its recipe and nutrition label line by line.</p>
        <div class="checklist" aria-label="What the dietitian checks">
          <span><b>✓</b>Ingredients</span><span><b>✓</b>Portion size</span><span><b>✓</b>Calories</span>
          <span><b>✓</b>Protein, carbs &amp; fat</span><span><b>✓</b>Fibre &amp; salt level</span><span><b>✓</b>Allergens</span>
        </div>
        <p class="s-lead" style="font-size:15px">If the kitchen changes a recipe, the mark comes off until the dietitian checks it again — so the label always matches what's on your plate.</p>
        <h3 style="font-size:22px;margin-top:22px!important">Dishes reviewed as suitable for</h3>
        <div class="conds">
          <span style="border-color:#F4B400">Diabetes</span><span style="border-color:#E0433B">High blood pressure</span><span style="border-color:#F2711C">High cholesterol</span>
          <span style="border-color:#9C2A6B">Thyroid</span><span style="border-color:#C04A8C">PCOS</span><span style="border-color:#E0433B">Heart care</span><span style="border-color:#1F8A4C">Weight management</span>
        </div>
      </div>
      <div class="diet-flow">
        <div class="fs"><i style="background:linear-gradient(135deg,#FFC93C,var(--carrot))">1</i><div><h3>Tell us what you need — only if you want to</h3><p>In the app you can add allergies, vegetarian preference and health needs. Health details are off by default and used only after you give consent.</p></div></div>
        <div class="fs"><i style="background:linear-gradient(135deg,var(--lime),var(--leaf))">2</i><div><h3>The menu highlights what fits you</h3><p>Dishes the dietitian reviewed as suitable for <b>all</b> your health needs are marked “Fits your preferences”. Anything with one of your allergens is flagged before you add it.</p></div></div>
        <div class="fs"><i style="background:linear-gradient(135deg,#C04A8C,var(--beet))">3</i><div><h3>Your details stay private</h3><p>Only our dietitian and doctor can see the health details you share. Kitchen staff, riders and cashiers never do, and they never appear in notifications or on food labels.</p></div></div>
        <div class="fs" style="background:var(--turmeric-l);border-color:#F6DE9A"><i style="background:var(--turmeric)">!</i><div><h3>Good food, not medical treatment</h3><p>Our dietitian's reviews help you choose balanced meals. They are not medical advice — please follow your own doctor's guidance for any health condition.</p></div></div>
      </div>
    </div>
  </div>
</section>

{{-- WELLNESS COACH --}}
<section class="s-sec" id="wellness" style="background:#fff">
  <div class="s-wrap">
    <div class="well">
      <div>
        <span class="s-kicker k-carrot">🤖 New · wellness coach</span>
        <h2 class="s-h2">Water, workout and food — your coach learns your day</h2>
        <p class="s-lead">The Daily Table app now helps you drink enough water and move every day. Switch on the coach and it looks at how much you drink and how often you work out, then nudges you at the right time and picks dishes from the menu that suit your day.</p>
        <div class="well-cards">
          <div class="wc water"><span class="e">💧</span><h3>Drink more water</h3><p>Count glasses towards your daily goal and get reminders between the hours you choose. Falling behind? The app tells you exactly how many glasses to drink now.</p></div>
          <div class="wc work"><span class="e">🔥</span><h3>Work out every day</h3><p>Log walks, yoga, gym, cycling or home workouts, keep your streak, get a simple idea for each day of the week and one motivating reminder.</p></div>
          <div class="wc coach"><span class="e">🍛</span><h3>Eat for your workout</h3><p>The coach suggests dishes from today's menu: light energy before you exercise, protein after, and hydrating dishes on days you drink less.</p></div>
        </div>
        <div class="watchline">
          <span>⌚ Works with Wear OS watches</span><span>⌚ Works with Apple Watch</span><span>🔒 Coach is off until you switch it on</span>
        </div>
        <p style="margin:16px 0 0;font-size:14px;color:var(--soft);line-height:1.6">Reminders show on your watch with <b>“I drank a glass”</b> and <b>“Did 20 min”</b> buttons. The coach uses only your daily glass count and workout minutes — never your health conditions, name or phone number — and you can switch it off any time, which deletes that data. Tips are for everyday wellbeing, not medical advice.</p>
      </div>
      <div>
        <div class="mock" aria-hidden="true"><div class="mock-in">
          <h4>Your wellness today</h4>
          <div class="mtip"><b style="display:block;font-size:13px;margin-bottom:2px">💧 Time to catch up on water</b>You're at 3 of 8 glasses; by now you'd usually be near 5. Drink 2 glasses in the next hour.</div>
          <div class="mc"><i style="background:#2F80ED">💧</i><div style="flex:1"><b>3 of 8 glasses of water</b><small>Reminders on · phone and watch</small><div class="mbar"><span style="width:37%;background:#2F80ED"></span></div></div></div>
          <div class="mc"><i style="background:#F2711C">🏃</i><div style="flex:1"><b>20 of 30 active minutes</b><small>🔥 4-day streak · keep it going</small><div class="mbar" style="background:rgba(242,113,28,.15)"><span style="width:66%;background:#F2711C"></span></div></div></div>
          <div class="mc" style="align-items:flex-start"><i style="background:#1F8A4C">🤖</i><div><b>From your coach</b><small>Nice walk this morning! Refuel with a protein-rich lunch and add a glass of buttermilk — you're a little behind on water today.</small></div></div>
          <h4 style="font-size:14px">🍛 After your workout</h4>
          <div class="mfood"><div><b>Egg curry rice</b>22 g protein for recovery</div><div><b>Millet meals</b>18 g protein</div></div>
          <h4 style="font-size:14px">💧 Hydrating dishes</h4>
          <div class="mfood"><div style="border-color:#2F80ED55"><b>Neer mor</b>Adds water to your day</div><div style="border-color:#2F80ED55"><b>Fruit cup</b>Fresh and hydrating</div></div>
        </div></div>
        <p style="text-align:center;font-size:12px;color:var(--soft);margin:12px 0 0">Example screen from the Daily Table app</p>
      </div>
    </div>
  </div>
</section>

{{-- HOW IT WORKS --}}
<section class="s-sec" id="how" style="background:#fff">
  <div class="s-wrap">
    <div class="s-center"><span class="s-kicker k-turmeric">How it works</span><h2 class="s-h2">One simple morning routine</h2></div>
    <div class="steps" style="margin-top:36px">
      <div class="step st1"><span class="t">10:00 AM</span><h3>You get one question</h3><p>“Lunch today?” Yes opens the menu. No skips today. Ignore it and nothing happens.</p></div>
      <div class="step st2"><span class="t">10:45 AM</span><h3>Pick and pay</h3><p>Choose your meal, see the full price, pay by UPI or card before the cut-off.</p></div>
      <div class="step st3"><span class="t">11:00 AM</span><h3>Cooked fresh</h3><p>The kitchen cooks only what's ordered, then packs and checks every meal.</p></div>
      <div class="step st4"><span class="t">12 – 1 PM</span><h3>At your door</h3><p>Track the rider live and confirm with a delivery code.</p></div>
    </div>
  </div>
</section>

{{-- TODAY'S MENU --}}
@if($branches->isNotEmpty())
<section class="s-sec" id="menu">
  <div class="s-wrap">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px">
      <div><span class="s-kicker k-tomato">🍛 On the menu</span><h2 class="s-h2">Cooked fresh at each branch</h2><p class="s-lead" style="max-width:640px">Every branch cooks its own menu. The app shows the menu of the branch that delivers to your address.</p></div>
      <a href="{{ $seo['android_url'] }}" class="s-btn carrot">Order in the app</a>
    </div>
    @include('site.partials.branch-menus', ['branches' => $branches])
  </div>
</section>
@endif

{{-- APP --}}
<section class="s-sec" id="app" style="background:#fff">
  <div class="s-wrap" style="display:flex;flex-direction:column;gap:72px">
    <div class="s-center"><span class="s-kicker k-beet">Inside the app</span><h2 class="s-h2">Everything you need, nothing you don't</h2></div>
    @foreach($features as $i => [$img, $alt, $kicker, $title, $paras, $tone, $bg])
      <div class="feat {{ $i % 2 ? 'rev' : '' }}">
        @if($i % 2 === 0)
          <div class="art" style="--bg:{{ $bg }}"><div class="phone" style="width:254px"><div style="width:254px;height:549px"><img src="{{ asset('images/app/'.$img) }}" alt="{{ $alt }}" width="390" height="844" loading="lazy" decoding="async"></div></div></div>
        @endif
        <div class="txt">
          <span class="num" style="color:{{ $numColor[$tone] }}"><b style="background:{{ $numColor[$tone] }}">0{{ $i + 1 }}</b>{{ $kicker }}</span>
          <h3>{{ $title }}</h3>
          @foreach($paras as $p)<p>{{ $p }}</p>@endforeach
        </div>
        @if($i % 2 === 1)
          <div class="art" style="--bg:{{ $bg }}"><div class="phone" style="width:254px"><div style="width:254px;height:549px"><img src="{{ asset('images/app/'.$img) }}" alt="{{ $alt }}" width="390" height="844" loading="lazy" decoding="async"></div></div></div>
        @endif
      </div>
    @endforeach
  </div>
</section>

{{-- HEALTH & PRIVACY --}}
<section class="s-sec">
  <div class="s-wrap">
    <div class="health">
      <div style="flex:1 1 340px;min-width:0">
        <span class="s-kicker" style="background:rgba(140,198,63,.2);color:#CDEB9F">Your health, your choice</span>
        <h2 style="margin-top:14px">Share preferences only if you want to</h2>
        <p>Health details are optional and used only for meal suggestions, with your permission. Skip them and the app works exactly the same.</p>
      </div>
      <div class="checks">
        <div><b>✓</b><span>Consent is off by default — you can withdraw any time</span></div>
        <div><b>✓</b><span>Kitchen staff and riders never see your health profile</span></div>
        <div><b>✓</b><span>No health conditions in notifications or on food labels</span></div>
        <div><b>✓</b><span>Suggestions, not medical advice — no cure claims, ever</span></div>
      </div>
    </div>
  </div>
</section>

{{-- KITCHENS --}}
<section class="s-sec" id="kitchens" style="background:#fff">
  <div class="s-wrap" style="display:flex;flex-wrap:wrap;gap:48px;align-items:center">
    <div style="flex:1 1 420px;min-width:0">
      <span class="s-kicker k-leaf">Our kitchens</span>
      <h2 class="s-h2">Cooked close to you, held to one standard</h2>
      <p class="s-lead">A main kitchen develops every recipe, sets quality checks and sources ingredients. Neighbourhood kitchens across Chennai cook and pack your meal locally, so it arrives fresh and on time.</p>
    </div>
    <div class="cards" style="flex:1 1 480px;grid-template-columns:repeat(auto-fit,minmax(min(210px,100%),1fr))">
      <div class="c leaf" style="padding:22px"><span class="ic">🛡️</span><h3 style="font-size:19px">FSSAI-registered</h3><p>Every kitchen site licensed and hygiene-logged daily.</p></div>
      <div class="c lime" style="padding:22px"><span class="ic">🥬</span><h3 style="font-size:19px">Dietitian-reviewed</h3><p class="mut">Recipes and nutrition labels checked before they go on the menu.</p></div>
      <div class="c turmeric" style="padding:22px"><span class="ic">🏷️</span><h3 style="font-size:19px">Batch-tracked</h3><p class="mut">Each meal is labelled with its batch and packing time.</p></div>
      <div class="c carrot" style="padding:22px"><span class="ic">🍲</span><h3 style="font-size:19px">Cooked to order</h3><p class="mut">We cook what's ordered by the cut-off, which keeps waste low.</p></div>
    </div>
  </div>
</section>

{{-- AREAS --}}
<section class="s-sec" id="areas" style="padding-bottom:40px">
  <div class="s-wrap">
    <div class="areas">
      <div style="flex:1 1 380px;min-width:0">
        <span class="s-kicker" style="background:rgba(255,255,255,.16);color:#fff">📍 Delivery areas</span>
        <h2 style="margin-top:12px">Where we deliver</h2>
        <p>We open new Chennai areas as each neighbourhood kitchen gets ready. Not covered yet? Tell us where you are and we'll let you know first.</p>
        @if (session('status'))<p role="status" class="note" style="background:var(--turmeric-l);color:var(--ink)">{{ session('status') }}</p>@endif
        @error('area')<p role="alert" class="note" style="background:var(--tomato-l);color:#8E1F19">{{ $message }}</p>@enderror
        <form method="post" action="{{ route('notify-me') }}#areas" class="pill-form">@csrf
          <label for="pin" class="sr">Your area or pincode</label>
          <input id="pin" name="area" required maxlength="80" value="{{ old('area') }}" placeholder="Your area or pincode">
          <button type="submit" class="s-btn carrot" style="height:48px">Notify me</button>
        </form>
      </div>
      <div style="flex:1 1 380px;display:flex;flex-wrap:wrap;gap:10px">
        @forelse ($zones as $z)
          @if ($z->status === 'live')
            <a href="{{ route('area', $z) }}" class="zone live">{{ $z->name }} · Live</a>
          @else
            <span class="zone soon">{{ $z->name }} · {{ $z->status === 'testing' ? 'Soon' : 'Planned' }}</span>
          @endif
        @empty
          <span class="zone soon">Chennai · Opening soon</span>
        @endforelse
      </div>
    </div>
  </div>
</section>

{{-- COMING NEXT --}}
<section style="padding:48px 0 88px">
  <div class="s-wrap">
    <h2 style="font-size:32px;margin-bottom:20px!important">Coming next</h2>
    <div class="next">
      <div style="border-color:#F4B400;background:var(--turmeric-l)"><span style="color:#7A5700">PHASE 2</span><h3>Breakfast</h3><p>Idli, pongal and more with an earlier morning reminder.</p></div>
      <div style="border-color:#8CC63F;background:var(--lime-l)"><span style="color:#3F6512">PHASE 2</span><h3>Weekly &amp; monthly plans</h3><p>Prepaid meal plans you can pause before the deadline.</p></div>
      <div style="border-color:#C04A8C;background:var(--beet-l)"><span style="color:var(--beet)">LATER</span><h3>Medicines</h3><p>Through a licensed pharmacy partner, kept fully separate from food.</p></div>
    </div>
  </div>
</section>

{{-- FAQ --}}
<section class="s-sec" id="faq" style="background:#fff">
  <div class="s-wrap">
    <div class="s-center" style="margin-bottom:28px"><span class="s-kicker k-tomato">FAQ</span><h2 class="s-h2">Questions people ask</h2></div>
    <div class="faq">
      @foreach($faq as $i => [$q, $a, $c])
        <details style="--c:{{ $c }}" @if($i === 0) open @endif><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
      @endforeach
    </div>
  </div>
</section>

{{-- DOWNLOAD --}}
<section class="s-sec" id="download">
  <div class="s-wrap">
    <div class="cta">
      <div style="flex:1 1 420px;min-width:0;display:flex;gap:22px;align-items:center;flex-wrap:wrap">
        <img src="{{ asset('images/app/app-icon.png') }}" alt="Daily Table app icon" width="112" height="112" style="border-radius:28px;box-shadow:0 18px 36px -18px rgba(0,0,0,.45);flex:0 0 112px">
        <div style="flex:1 1 300px"><h2>Tomorrow's lunch starts with one tap.</h2><p>Download Daily Table and we'll ask you at 10 AM.</p></div>
      </div>
      <a href="{{ $seo['android_url'] }}" class="s-btn dark big">{!! $android !!}<span class="s2"><small>Download for</small>Android</span></a>
    </div>
  </div>
</section>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'Restaurant','name'=>'Daily Table','servesCuisine'=>'South Indian','areaServed'=>'Chennai','url'=>url('/'),'priceRange'=>'₹₹'], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endsection
