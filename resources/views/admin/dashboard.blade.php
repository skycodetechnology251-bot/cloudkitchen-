@extends('layouts.admin')
@section('title', 'Overview')
@section('context')
  @if($canPickAll)
    <form method="get" class="row" style="gap:6px;flex-wrap:nowrap">
      <label for="branch" class="small" style="font-weight:800;color:var(--muted)">Showing</label>
      <select id="branch" name="branch" onchange="this.form.submit()" aria-label="Show numbers for">
        @if(auth()->user()->seesAllKitchens() || $allKitchens->count() > 1)<option value="all" @selected(! $branch)>All branches</option>@endif
        @foreach($allKitchens as $k)<option value="{{ $k->id }}" @selected($branch?->id === $k->id)>{{ $k->name }}</option>@endforeach
      </select>
      <noscript><button class="btn small">Show</button></noscript>
    </form>
  @else
    <span class="chip" style="font-size:13px;padding:8px 12px">{{ $scope }}</span>
  @endif
@endsection
@section('content')
@php
  $u = auth()->user();
  $hour = (int) $now->format('G');
  $rs = fn ($p) => '₹'.number_format($p / 100);
  $avg = $today['orders'] ? intdiv($today['sales'], $today['orders']) : 0;
  $pct = function ($a, $b) { if (! $b) { return $a ? null : 0; } return (int) round(($a - $b) / $b * 100); };
  $dOrders = $pct($today['orders'], $yday['orders']);
  $dSales = $pct($today['sales'], $yday['sales']);
  $delivered = $status['delivered'] ?? 0;
  $inKitchen = ($status['confirmed'] ?? 0) + ($status['accepted'] ?? 0) + ($status['preparing'] ?? 0) + ($status['packed'] ?? 0);
  $onWay = $status['picked_up'] ?? 0;
  $tones = ['teal' => ['#1FA67A', '#0F5C4D'], 'blue' => ['#5B8CF5', '#1F4FC2'], 'coral' => ['#F48A5E', '#C9472A'], 'amber' => ['#F2B33D', '#C27407'], 'purple' => ['#9F70F5', '#5B30C0'], 'green' => ['#3CC184', '#167D49'], 'pink' => ['#EE6AA0', '#B8285F'], 'sky' => ['#36B8DE', '#0A7499']];
  $weekMax = max(1, $week->max('sales'));
  $barTones = ['blue', 'purple', 'pink', 'coral', 'amber', 'sky', 'green'];
  // status mix donut
  $mix = collect([
    ['New', ($status['confirmed'] ?? 0) + ($status['accepted'] ?? 0), '#5B8CF5'],
    ['Cooking', $status['preparing'] ?? 0, '#F48A5E'],
    ['Packed', $status['packed'] ?? 0, '#F2B33D'],
    ['On the way', $onWay, '#9F70F5'],
    ['Delivered', $delivered, '#3CC184'],
    ['Cancelled', $cancelled, '#C9CFD3'],
  ]);
  $mixTotal = $mix->sum(1);
  $stops = []; $acc = 0;
  foreach ($mix as $s) { if ($s[1] > 0) { $from = $acc / max(1, $mixTotal) * 360; $acc += $s[1]; $stops[] = $s[2].' '.round($from, 2).'deg '.round($acc / $mixTotal * 360, 2).'deg'; } }
  $donut = $stops ? 'conic-gradient('.implode(',', $stops).')' : 'conic-gradient(#E9EEF0 0deg 360deg)';
  $chTotal = max(1, $channels->sum());
  $channelRows = [['App', $channels['app'] ?? 0, 'blue'], ['Website', $channels['web'] ?? 0, 'purple'], ['Counter POS', $channels['pos'] ?? 0, 'amber']];
  $topMax = max(1, (int) $top->max('qty'));
  $branchMax = max(1, $branches->max('sales'));
  $statusChip = ['awaiting_payment' => 'grey', 'confirmed' => 'blue', 'accepted' => 'blue', 'preparing' => 'coral', 'packed' => 'amber', 'picked_up' => 'purple', 'delivered' => 'green', 'cancelled' => 'grey', 'failed' => 'coral'];
  $zoneChip = ['live' => 'green', 'testing' => 'amber', 'draft' => 'grey', 'paused' => 'coral', 'closed' => 'grey'];
  $avatarTones = ['blue', 'purple', 'pink', 'coral', 'amber', 'teal', 'sky', 'green'];
  $svg = [
    'pos' => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M7 20h10M12 16v4"/>',
    'flame' => '<path d="M12 3c2 3 5 4 5 8a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-4 1-7Z"/>',
    'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/>',
    'chart' => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    'wallet' => '<rect x="3" y="6" width="18" height="13" rx="3"/><path d="M16 12h2M3 10h18"/>',
    'pin' => '<path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
    'store' => '<path d="M4 10h16l-1-5H5zM5 10v10h14V10M10 20v-5h4v5"/>',
    'bag' => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
    'rupee' => '<path d="M7 5h10M7 9h10M7 5c6 0 6 8 0 8l7 7"/>',
    'avg' => '<path d="M4 18 10 12l4 4 6-8"/><path d="M15 8h5v5"/>',
    'pot' => '<path d="M4 10h16v4a6 6 0 0 1-6 6h-4a6 6 0 0 1-6-6v-4ZM2 10h20M9 6c0-1 1-1 1-2M14 6c0-1 1-1 1-2"/>',
    'bike' => '<circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-7h3M9 7h4"/>',
    'bell' => '<path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8"/><path d="M10 20a2 2 0 0 0 4 0"/>',
    'heart' => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/>',
    'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a5 5 0 0 1 3.5 6"/>',
  ];
  $actions = array_values(array_filter([
    $u->hasPermission('pos.use') ? [route('admin.pos.open'), 'Open POS', 'Bill at the counter', 'pos', 'teal'] : null,
    $u->hasPermission('kitchen.board') && $kitchens->count() ? [route('admin.kitchen', $kitchens->first()), 'Kitchen board', $kitchens->first()->name, 'flame', 'coral'] : null,
    $u->hasPermission('menu.publish') ? [route('admin.menus.index'), 'Daily menu', 'Publish tomorrow', 'calendar', 'amber'] : null,
    $u->hasPermission('orders.view') ? [route('admin.orders.index'), 'Orders', 'Track every order', 'bag', 'blue'] : null,
    $u->hasPermission('fin.reports') ? [route('admin.reports'), 'Reports', 'Income, expenses, GST', 'chart', 'sky'] : null,
    $u->hasPermission('staff.salary') ? [route('admin.salaries'), 'Payroll', 'Pay this month', 'wallet', 'green'] : null,
    $u->hasPermission('zones.edit') && $u->seesAllKitchens() ? [route('admin.branches.create'), 'Add a branch', 'With its zones', 'store', 'purple'] : null,
    $u->hasPermission('zones.edit') ? [route('admin.zones.create'), 'Add a zone', 'New delivery area', 'pin', 'pink'] : null,
  ]));
  $kpis = [
    ['Orders today', number_format($today['orders']), $dOrders, 'vs '.$yday['orders'].' yesterday', 'blue', 'bag'],
    ['Sales today', $rs($today['sales']), $dSales, 'vs '.$rs($yday['sales']).' yesterday', 'purple', 'rupee'],
    ['Average order', $rs($avg), false, 'per paid order today', 'pink', 'avg'],
    ['In the kitchen', number_format($inKitchen), false, 'new, cooking or packed', 'coral', 'pot'],
    ['Out for delivery', number_format($onWay), false, $delivered.' delivered so far', 'amber', 'bike'],
    $newCustomers !== null ? ['New customers', number_format($newCustomers), false, $riders.' riders on duty', 'green', 'users'] : ['Riders on duty', number_format($riders), false, 'at your branch', 'green', 'bike'],
  ];
@endphp


{{-- Header: greeting | page title --}}
<section class="ov-head">
  <div>
    <h1>Good {{ $hour < 12 ? 'morning' : ($hour < 17 ? 'afternoon' : 'evening') }}, {{ strtok($u->name, ' ') }} 👋</h1>
    <p>{{ $now->format('l, j F') }}</p>
  </div>
  <div>
    <div class="ov-title">Overview</div>
    <p>{{ $scope }} at a glance: today's jobs, meals and key numbers.</p>
  </div>
</section>

{{-- 1. What to do today --}}
@php $totalTasks = count($todo) + $doneTasks; @endphp
<section class="panel" style="margin-bottom:18px">
  <div class="panel-head">
    <div><h2>What to do today</h2><div class="sub">Do these to keep service on track. Each button takes you straight there.</div></div>
    @if($totalTasks)
      <div class="done-meter" role="img" aria-label="{{ $doneTasks }} of {{ $totalTasks }} tasks done">{{ $doneTasks }} of {{ $totalTasks }} tasks done<div class="bar"><i style="width:{{ round($doneTasks / $totalTasks * 100) }}%"></i></div></div>
    @endif
  </div>
  @forelse($todo as $t)
    <a class="task {{ ! empty($t['urgent']) ? 't-urgent' : '' }}" href="{{ $t['href'] }}">
      <span class="task-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $svg[$t['kind'] ?? 'calendar'] !!}</svg></span>
      <span class="task-t"><b>{{ $t['text'] }}</b>@if(! empty($t['desc']))<span>{{ $t['desc'] }}</span>@endif</span>
      <span class="btn small">{{ $t['cta'] }} ›</span>
    </a>
  @empty
    <div class="empty-note"><span style="font-size:24px" aria-hidden="true">🎉</span> All done. Tomorrow's menus are published and nothing is waiting for you.</div>
  @endforelse
</section>

{{-- 2. Today's meals --}}
<div class="panel-head"><h2>Today's meals</h2></div>
<div class="meal-grid">
  @foreach($meals as $k => $m)
    @php
      $state = ! $m['dishes'] ? ['none', 'No menu'] : ($m['closed'] ? ['closed', 'Orders closed'] : ($m['soon'] ? ['soon', 'Closing soon'] : ['open', 'Open']));
      $cap = $m['capacity'];
    @endphp
    <a class="mealc" href="{{ route('admin.menus.index', ['date' => $now->toDateString(), 'meal' => $k] + ($branch ? ['kitchen' => $branch->id] : [])) }}" style="--mc:{{ $m['color'] }}" aria-label="{{ $m['label'] }}: {{ $m['orders'] }} orders, {{ $state[1] }}">
      <div class="mealc-top">
        <span class="mealc-ico" aria-hidden="true">{{ $m['icon'] }}</span>
        <span><b>{{ $m['label'] }}</b><small>Orders: {{ $m['orders'] }}</small></span>
        <span class="pill {{ $state[0] }}">{{ $state[1] }}</span>
      </div>
      <div class="mealc-row"><span>🕘 Cut-off {{ $m['cutoff_at']->format('g:i A') }}</span><span>{{ $cap ? $m['sold'].' / '.$cap.' portions' : 'Delivery '.str_replace('-', '–', $m['slots'][0] ?? '') }}</span></div>
      <div class="bar" role="img" aria-label="{{ $cap ? $m['sold'].' of '.$cap.' portions sold' : 'no portions set' }}"><i style="width:{{ $cap ? min(100, round($m['sold'] / $cap * 100)) : 0 }}%"></i></div>
      <div class="small muted">{{ $m['done'] }} delivered · {{ $m['open'] }} in progress · {{ $m['dishes'] }} {{ $m['dishes'] === 1 ? 'dish' : 'dishes' }}</div>
    </a>
  @endforeach
</div>

{{-- 3. Today in numbers --}}
@php
  $vs = function ($a, $b) { if (! $b) { return [$a ? 'New today' : 'Same as last week', $a ? 'up' : 'flat']; } $p = round(($a - $b) / $b * 100, 1); return [$p == 0 ? 'Same as last week' : ($p > 0 ? '▲ +' : '▼ ').$p.'% vs last week', $p > 0 ? 'up' : ($p < 0 ? 'down' : 'flat')]; };
  $tiles = [
    ['Money received', $rs($today['sales']), $vs($today['sales'], $lastWeek['sales']), 'green', 'rupee'],
    ['Orders', number_format($today['orders']), $vs($today['orders'], $lastWeek['orders']), 'blue', 'bag'],
    ['Delivered', number_format($delivered), [$onWay.' on the way · '.$inKitchen.' in the kitchen', 'flat'], 'amber', 'bike'],
    $newCustomers !== null ? ['New customers', number_format($newCustomers), ['signed up today', 'flat'], 'pink', 'users'] : ['Riders on duty', number_format($riders), ['ready to deliver', 'flat'], 'pink', 'bike'],
  ];
@endphp
<div class="panel-head"><h2>Today in numbers</h2></div>
<div class="kpi2-grid">
  @foreach($tiles as [$label, $value, [$diff, $dir], $tone, $icon])
    <div class="kpi2 k-{{ $tone }}">
      <span class="k-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $svg[$icon] !!}</svg></span>
      <span class="k-l">{{ $label }}</span><span class="k-v">{{ $value }}</span><span class="k-d {{ $dir }}">{{ $diff }}</span>
    </div>
  @endforeach
</div>

{{-- Shortcuts --}}
@if($actions)
  <div class="panel-head"><h2>Shortcuts</h2></div>
  <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(170px,1fr));margin-bottom:18px">
    @foreach($actions as [$href, $title, $sub, $icon, $tone])
      <a href="{{ $href }}" class="soft s-{{ $tone }} tile">
        <span class="ico i-{{ $tone }}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg[$icon] !!}</svg></span>
        <span>{{ $title }}<br><span class="small muted" style="font-weight:600">{{ $sub }}</span></span>
      </a>
    @endforeach
  </div>
@endif

{{-- 4. More details --}}
<details class="dash-more" @if(request('details')) open @endif>
  <summary><span class="ico i-sky" style="width:34px;height:34px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;color:#fff" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span><span>More details<br><span class="small muted" style="font-weight:600">Sales chart, order pipeline, branches, top dishes and latest orders</span></span><span class="chev" aria-hidden="true">⌄</span></summary>
  <div style="margin-top:16px">
{{-- Sales chart + status donut --}}
<div class="grid" style="grid-template-columns:minmax(0,2fr) minmax(0,1fr);margin-bottom:18px" id="dash-row1">
  <section class="panel">
    <div class="row between"><h2><span class="dot" style="background:#5B8CF5"></span>Sales · last 7 days</h2><span class="chip blue">{{ $week->sum('orders') }} orders · {{ $rs($week->sum('sales')) }}</span></div>
    <div class="sub">Paid orders by service day. Hover a bar for details.</div>
    <div class="bars" role="img" aria-label="Sales for the last 7 days">
      @foreach($week as $i => $d)
        @php
          [$c1, $c2] = $tones[$barTones[$i % 7]];
          $h = $d['sales'] ? max(6, round($d['sales'] / $weekMax * 100)) : 2;
        @endphp
        <div class="b {{ $d['today'] ? 'today' : '' }}" title="{{ $d['date'] }}: {{ $d['orders'] }} orders · {{ $rs($d['sales']) }}">
          <div class="col" style="height:{{ $h }}%;background:linear-gradient(180deg,{{ $c1 }},{{ $c2 }});{{ $d['today'] ? 'box-shadow:0 10px 22px -10px '.$c2 : '' }}">@if($d['sales'])<span>{{ $d['sales'] >= 100000 ? '₹'.round($d['sales'] / 100000, 1).'k' : $rs($d['sales']) }}</span>@endif</div>
          <div class="lbl">{{ $d['label'] }}</div>
        </div>
      @endforeach
    </div>
  </section>
  <section class="panel">
    <h2><span class="dot" style="background:#F48A5E"></span>Today's orders</h2>
    <div class="sub">Where every order is right now.</div>
    <div class="row" style="gap:18px;flex-wrap:nowrap;align-items:center">
      <div class="donut" style="background:{{ $donut }}" role="img" aria-label="{{ $mixTotal }} orders today by status"><div class="mid"><b>{{ $mixTotal }}</b><span>orders</span></div></div>
      <div class="legend">
        @foreach($mix as [$name, $n, $color])<div><i style="background:{{ $color }}"></i>{{ $name }}<b>{{ $n }}</b></div>@endforeach
      </div>
    </div>
  </section>
</div>

{{-- Live pipeline --}}
<section class="panel" style="margin-bottom:18px">
  <div class="row between"><h2><span class="dot" style="background:#9F70F5"></span>Live order pipeline</h2>@if($u->hasPermission('orders.view'))<a class="btn ghost small" href="{{ route('admin.orders.index') }}">All orders</a>@endif</div>
  <div class="sub">Today's orders moving from the kitchen to the customer's door.</div>
  <div class="pipe">
    @foreach($pipeline as [$name, $n, $tone, $icon])
      <div class="st t-{{ $tone }}">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg>
        <b>{{ $n }}</b><span>{{ $name }}{{ ! $loop->last ? ' →' : '' }}</span>
      </div>
    @endforeach
  </div>
</section>

{{-- Branches / top dishes / channels --}}
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(320px,100%),1fr));margin-bottom:18px">
  <section class="panel">
    <div class="row between"><h2><span class="dot" style="background:#3CC184"></span>{{ $branches->count() > 1 ? 'Branches today' : 'Your branch today' }}</h2>@if($u->hasPermission('zones.edit'))<a class="btn ghost small" href="{{ route('admin.branches.index') }}">Branches</a>@endif</div>
    <div class="sub">Sales today and whether tomorrow's menu is published.</div>
    <div class="rank">
      @forelse($branches as $i => $b)
        @php [$c1, $c2] = $tones[['green', 'blue', 'coral', 'purple', 'amber', 'pink', 'sky', 'teal'][$i % 8]]; @endphp
        <div class="r">
          <span class="n" style="background:linear-gradient(135deg,{{ $c1 }},{{ $c2 }})">{{ $b['k']->code ? mb_substr($b['k']->code, 0, 2) : $i + 1 }}</span>
          <div>
            <div class="row between small" style="flex-wrap:nowrap"><b>{{ $b['k']->name }} @if(! $b['k']->is_open)<span class="chip grey" style="font-size:10px">Closed</span>@endif</b><b>{{ $rs($b['sales']) }}</b></div>
            <div class="track"><i style="width:{{ round($b['sales'] / $branchMax * 100) }}%;background:linear-gradient(90deg,{{ $c1 }},{{ $c2 }})"></i></div>
            <div class="small muted" style="margin-top:4px">{{ $b['orders'] }} orders · tomorrow: @if($b['tomorrow'])<span style="color:#167D49;font-weight:800">{{ $b['tomorrow'] }} dishes ✓</span>@else<span style="color:#C9472A;font-weight:800">menu not published</span>@endif</div>
          </div>
          <span></span>
        </div>
      @empty
        <p class="muted">No branch assigned yet.</p>
      @endforelse
    </div>
  </section>

  <section class="panel">
    <h2><span class="dot" style="background:#F2B33D"></span>Top dishes · 7 days</h2>
    <div class="sub">Most ordered plates across {{ $branches->count() > 1 ? 'your branches' : 'the branch' }}.</div>
    <div class="rank">
      @forelse($top as $i => $d)
        @php [$c1, $c2] = $tones[['amber', 'coral', 'pink', 'purple', 'blue', 'sky'][$i % 6]]; @endphp
        <div class="r">
          <span class="n" style="background:linear-gradient(135deg,{{ $c1 }},{{ $c2 }})">{{ $i + 1 }}</span>
          <div>
            <div class="row between small" style="flex-wrap:nowrap"><b>{{ $d->name }}</b><span class="muted">{{ $rs($d->amount) }}</span></div>
            <div class="track"><i style="width:{{ round($d->qty / $topMax * 100) }}%;background:linear-gradient(90deg,{{ $c1 }},{{ $c2 }})"></i></div>
          </div>
          <b>{{ $d->qty }}</b>
        </div>
      @empty
        <p class="muted">No dishes sold in the last 7 days yet.</p>
      @endforelse
    </div>
  </section>

  <section class="panel">
    <h2><span class="dot" style="background:#36B8DE"></span>Where orders come from</h2>
    <div class="sub">Paid orders in the last 7 days.</div>
    <div class="rank">
      @foreach($channelRows as [$name, $n, $tone])
        @php [$c1, $c2] = $tones[$tone]; @endphp
        <div class="r">
          <span class="n" style="background:linear-gradient(135deg,{{ $c1 }},{{ $c2 }})">{{ mb_substr($name, 0, 1) }}</span>
          <div>
            <div class="row between small"><b>{{ $name }}</b><span class="muted">{{ round($n / $chTotal * 100) }}%</span></div>
            <div class="track"><i style="width:{{ round($n / $chTotal * 100) }}%;background:linear-gradient(90deg,{{ $c1 }},{{ $c2 }})"></i></div>
          </div>
          <b>{{ $n }}</b>
        </div>
      @endforeach
    </div>
    <div class="mini" style="margin-top:14px">
      <div class="soft s-green" style="padding:10px 12px"><b style="font-size:20px">{{ $riders }}</b><div class="small muted">riders on duty</div></div>
      <div class="soft s-coral" style="padding:10px 12px"><b style="font-size:20px">{{ $cancelled }}</b><div class="small muted">cancelled today</div></div>
    </div>
  </section>
</div>

{{-- Low stock / latest orders / zones --}}
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(320px,100%),1fr))">
  <section class="panel">
    <h2><span class="dot" style="background:#C9472A"></span>Running low today</h2>
    <div class="sub">Dishes with 10 or fewer portions left.</div>
    <div style="display:grid;gap:8px">
      @forelse($low as $m)
        @php $left = max(0, $m->capacity - $m->sold - $m->reserved); @endphp
        <div class="stock {{ $left === 0 ? 'out' : '' }}">
          <span class="ico i-{{ $left === 0 ? 'coral' : 'amber' }}" style="width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;flex:0 0 34px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">{!! $svg['pot'] !!}</svg></span>
          <div style="flex:1"><b>{{ $m->dish?->name }}</b>@if($kitchens->count() > 1)<div class="small muted">{{ $m->kitchen?->name }}</div>@endif</div>
          <span class="chip {{ $left === 0 ? 'coral' : 'amber' }}">{{ $left === 0 ? 'Sold out' : $left.' left' }}</span>
        </div>
      @empty
        <div class="soft s-green" style="padding:14px"><b>All good</b><div class="small muted">No dish is close to selling out today.</div></div>
      @endforelse
    </div>
  </section>

  <section class="panel">
    <div class="row between"><h2><span class="dot" style="background:#5B8CF5"></span>Latest orders</h2>@if($u->hasPermission('orders.view'))<a class="btn ghost small" href="{{ route('admin.orders.index') }}">See all</a>@endif</div>
    <div class="sub">The newest orders as they come in.</div>
    @forelse($recent as $i => $o)
      @php $name = $o->user?->name ?? 'Walk-in'; @endphp
      <div class="ord">
        <span class="avatar i-{{ $avatarTones[crc32($name) % 8] }}" aria-hidden="true">{{ strtoupper(mb_substr($name, 0, 1)) }}</span>
        <div><a href="{{ route('admin.orders.show', $o) }}"><b>{{ $o->number }}</b></a><div class="small muted">{{ $name }} · {{ strtoupper($o->channel) }}@if($kitchens->count() > 1) · {{ $o->kitchen?->name }}@endif</div></div>
        <b>₹{{ $o->rupees() }}</b>
        <span class="chip {{ $statusChip[$o->status] ?? 'grey' }}">{{ ucfirst(str_replace('_', ' ', $o->status === 'picked_up' ? 'on the way' : $o->status)) }}</span>
      </div>
    @empty
      <div class="soft s-blue" style="padding:14px"><b>No orders yet</b><div class="small muted">New orders will appear here.</div></div>
    @endforelse
  </section>

  <section class="panel">
    <div class="row between"><h2><span class="dot" style="background:#EE6AA0"></span>Delivery zones</h2>@if($u->hasPermission('zones.edit'))<a class="btn ghost small" href="{{ route('admin.zones.create') }}">+ Add zone</a>@endif</div>
    <div class="sub">Areas you deliver to and their status.</div>
    <div style="display:grid;gap:8px">
      @forelse($zones as $z)
        <div class="row between soft s-{{ $zoneChip[$z->status] === 'green' ? 'green' : ($zoneChip[$z->status] === 'amber' ? 'amber' : 'pink') }}" style="padding:10px 12px;flex-wrap:nowrap">
          <div><b>{{ $z->name }}</b><div class="small muted">{{ $z->city ?: '—' }} · {{ $z->kitchens_count }} {{ $z->kitchens_count == 1 ? 'branch' : 'branches' }}</div></div>
          <span class="chip {{ $zoneChip[$z->status] ?? 'grey' }}">{{ ucfirst($z->status) }}</span>
        </div>
      @empty
        <p class="muted">No zones yet.</p>
      @endforelse
    </div>
  </section>
</div>
  </div>
</details>
@endsection
@push('head')
<style>
.dash-pick{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.18);padding:6px 6px 6px 14px;border-radius:999px}
.dash-pick select{min-height:40px;border-radius:999px;border:0;padding:0 14px;font-weight:800;background:#fff;color:#12302A;min-width:200px}
.todo{display:grid;gap:10px}
.todo-i{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:16px;text-decoration:none;color:var(--ink);border:1.5px solid transparent;transition:transform .15s}
.todo-i:hover{transform:translateX(3px)}
.todo-e{font-size:24px;width:40px;text-align:center}.todo-t{flex:1;font-weight:700;font-size:15px}
.t-amber-soft{background:#FFF5D6;border-color:#F6DE9A}.t-blue-soft{background:#EAF0FF;border-color:#C9D8FB}.t-coral-soft{background:#FFEDE6;border-color:#F6C9B6}.t-purple-soft{background:#F0EAFE;border-color:#D9CBFA}
.meal-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}
.meal-card{background:#fff;border-radius:20px;padding:16px;border:1px solid var(--line);border-top:5px solid var(--mc);text-decoration:none;color:var(--ink);display:grid;gap:8px;transition:transform .15s,box-shadow .15s}
.meal-card:hover{transform:translateY(-3px);box-shadow:0 18px 36px -26px rgba(0,0,0,.5)}
.mc-t{font-weight:800;font-size:17px}.mc-n{font-size:34px;font-weight:800;line-height:1}.mc-n small{font-size:14px;color:var(--muted);font-weight:700}
.mc-bar{height:8px;border-radius:99px;background:#EEF2F1;overflow:hidden}.mc-bar span{display:block;height:100%;background:var(--mc);border-radius:99px}
.dash-more>summary{cursor:pointer;font-weight:800;font-size:16px;padding:16px 18px;background:#fff;border-radius:18px;border:1px solid var(--line);list-style:none}
.dash-more>summary::-webkit-details-marker{display:none}
.dash-more[open]>summary{border-color:var(--acc1)}
@media (max-width:1000px){#dash-row1{grid-template-columns:1fr!important}}</style>
@endpush
