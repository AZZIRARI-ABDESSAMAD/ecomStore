<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>ThermMos COD Dashboard</title>
  <style>
    :root {
      color-scheme: light;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      color: #0f172a;
      background: #f8fafc;
      --border: #e2e8f0;
      --muted: #64748b;
      --navy: #183154;
    }

    * { box-sizing: border-box; }
    body { min-width: 320px; margin: 0; background: #f8fafc; }
    button, input, select { font: inherit; }
    button, a, select { -webkit-tap-highlight-color: transparent; }
    a { color: inherit; }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 5;
      border-bottom: 1px solid var(--border);
      background: rgba(255,255,255,.94);
      backdrop-filter: blur(12px);
    }
    .topbar-inner {
      width: min(1540px, 100%);
      min-height: 68px;
      margin: 0 auto;
      padding: 0 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }
    .brand { color: #183154; font-size: 19px; font-weight: 850; letter-spacing: 1.4px; text-decoration: none; }
    .brand span { color: #65a3a5; }
    .topbar-actions { display: flex; align-items: center; gap: 16px; }
    .workspace-label { color: var(--muted); font-size: 13px; font-weight: 600; }
    .sign-out {
      min-height: 40px;
      padding: 0 14px;
      border: 1px solid var(--border);
      border-radius: 9px;
      background: #fff;
      color: #334155;
      font-weight: 650;
      cursor: pointer;
    }
    .sign-out:hover { background: #f8fafc; }

    main { width: min(1540px, 100%); margin: 0 auto; padding: 30px 28px 56px; }
    .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 22px; }
    .eyebrow { margin: 0 0 7px; color: #64748b; font-size: 12px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
    h1 { margin: 0; color: #0f172a; font-size: clamp(24px, 3vw, 32px); letter-spacing: -.03em; }
    .page-description { margin: 7px 0 0; color: var(--muted); font-size: 14px; }
    .stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin-bottom: 22px; }
    .stat-card, .panel, .packing-bar {
      border: 1px solid var(--border);
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 2px 6px rgba(15, 23, 42, .035);
    }
    .stat-card { min-width: 0; padding: 18px; }
    .stat-label { display: block; min-height: 36px; color: var(--muted); font-size: 12px; font-weight: 650; line-height: 1.5; }
    .stat-value { display: block; margin-top: 8px; color: #0f172a; font-size: clamp(22px, 2.2vw, 28px); font-weight: 750; letter-spacing: -.035em; }
    .stat-currency { color: #475569; font-size: 12px; font-weight: 700; letter-spacing: 0; }

    .toolbar { display: flex; flex-direction: column; gap: 16px; margin-bottom: 16px; }
    .tabs { display: flex; gap: 7px; overflow-x: auto; padding: 2px 0 5px; scrollbar-width: thin; }
    .tab {
      min-height: 38px;
      flex: 0 0 auto;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 0 12px;
      border: 1px solid transparent;
      border-radius: 9px;
      color: #475569;
      font-size: 13px;
      font-weight: 650;
      text-decoration: none;
      white-space: nowrap;
    }
    .tab:hover { background: #eef2f7; }
    .tab.active { border-color: #cbd5e1; background: #fff; color: #0f172a; box-shadow: 0 1px 2px rgba(15,23,42,.05); }
    .tab-count { min-width: 22px; padding: 2px 6px; border-radius: 99px; background: #f1f5f9; color: #475569; font-size: 11px; text-align: center; }
    .tab.active .tab-count { background: #e2e8f0; color: #0f172a; }
    .search-row { display: flex; align-items: center; gap: 10px; }
    .search-form { display: flex; width: min(430px, 100%); gap: 8px; }
    .search-input {
      width: 100%;
      min-width: 0;
      min-height: 42px;
      padding: 0 13px;
      border: 1px solid #cbd5e1;
      border-radius: 9px;
      outline: none;
      background: #fff;
      color: #0f172a;
      font-size: 14px;
    }
    .search-input:focus, .note-input:focus, .status-select:focus { border-color: #7c9bc3; box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
    .search-button {
      min-height: 42px;
      padding: 0 14px;
      border: 0;
      border-radius: 9px;
      background: #183154;
      color: #fff;
      font-weight: 650;
      cursor: pointer;
    }

    .packing-bar { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px; padding: 15px 17px; }
    .packing-icon { width: 34px; height: 34px; flex: 0 0 34px; display: grid; place-items: center; border-radius: 9px; background: #eff6ff; color: #2563eb; font-size: 17px; font-weight: 800; }
    .packing-copy { min-width: 0; }
    .packing-title { margin: 0; color: #1e293b; font-size: 13px; font-weight: 750; }
    .packing-content { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; margin-top: 7px; color: var(--muted); font-size: 13px; }
    .pack-total { color: #334155; font-weight: 700; }
    .pack-chip { padding: 4px 8px; border: 1px solid #dbeafe; border-radius: 7px; background: #f8fbff; color: #1e40af; font-size: 12px; font-weight: 650; }

    .panel { overflow: hidden; }
    .panel-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 17px 18px; border-bottom: 1px solid var(--border); }
    .panel-heading h2 { margin: 0; color: #1e293b; font-size: 15px; font-weight: 750; }
    .result-count { color: var(--muted); font-size: 12px; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; min-width: 1260px; border-collapse: collapse; }
    th, td { padding: 13px 12px; border-bottom: 1px solid #edf1f5; text-align: left; vertical-align: middle; }
    th { background: #f8fafc; color: #64748b; font-size: 11px; font-weight: 750; letter-spacing: .035em; text-transform: uppercase; white-space: nowrap; }
    td { color: #334155; font-size: 12px; }
    tbody tr:last-child td { border-bottom: 0; }
    tbody tr:hover { background: #fbfdff; }
    .order-id { color: #64748b; font-variant-numeric: tabular-nums; }
    .customer-name { color: #0f172a; font-weight: 700; }
    .phone-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; white-space: nowrap; }
    .phone-number { color: #334155; font-variant-numeric: tabular-nums; }
    .contact-button { min-height: 28px; display: inline-flex; align-items: center; padding: 0 8px; border: 1px solid transparent; border-radius: 6px; font-size: 11px; font-weight: 700; text-decoration: none; }
    .whatsapp { border-color: #bbf7d0; background: #f0fdf4; color: #15803d; }
    .whatsapp:hover { background: #dcfce7; }
    .call { border-color: #dbeafe; background: #eff6ff; color: #1d4ed8; }
    .address { max-width: 210px; color: #475569; line-height: 1.5; overflow-wrap: anywhere; }
    .qty-list { display: flex; flex-wrap: wrap; gap: 5px; min-width: 110px; }
    .qty-chip { padding: 4px 7px; border-radius: 6px; background: #f1f5f9; color: #475569; font-size: 11px; white-space: nowrap; }
    .order-total { color: #0f172a; font-weight: 750; white-space: nowrap; }
    .status-select {
      max-width: 150px;
      min-height: 34px;
      padding: 0 27px 0 9px;
      border: 1px solid;
      border-radius: 8px;
      outline: none;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
    }
    .status-select:disabled { opacity: .65; cursor: wait; }
    .status-new { border-color: #bfdbfe; background: #eff6ff; color: #1d4ed8; }
    .status-confirmed { border-color: #fde68a; background: #fffbeb; color: #b45309; }
    .status-shipping { border-color: #e9d5ff; background: #faf5ff; color: #7e22ce; }
    .status-delivered { border-color: #a7f3d0; background: #ecfdf5; color: #047857; }
    .status-canceled { border-color: #fecdd3; background: #fff1f2; color: #be123c; }
    .note-input { width: 175px; min-height: 34px; padding: 0 9px; border: 1px solid #cbd5e1; border-radius: 7px; outline: none; background: #fff; color: #334155; font-size: 12px; }
    .note-input:disabled { opacity: .65; }
    .date { color: #64748b; white-space: nowrap; }
    .delete-button { min-height: 32px; padding: 0 9px; border: 1px solid #fecdd3; border-radius: 7px; background: #fff; color: #be123c; font-size: 12px; font-weight: 650; cursor: pointer; }
    .delete-button:hover { background: #fff1f2; }
    .empty { padding: 46px 16px; color: var(--muted); text-align: center; }
    .pagination { padding: 13px 17px; border-top: 1px solid var(--border); color: #475569; font-size: 13px; }
    .pagination nav { display: flex; align-items: center; justify-content: space-between; gap: 14px; }
    .pagination nav > div:first-child { color: var(--muted); }
    .pagination nav > div:last-child > span, .pagination nav a { display: inline-flex; align-items: center; gap: 5px; }
    .pagination a, .pagination span[aria-current] { min-width: 32px; min-height: 32px; justify-content: center; padding: 0 8px; border: 1px solid var(--border); border-radius: 7px; background: #fff; text-decoration: none; }

    .toast {
      position: fixed;
      z-index: 10;
      right: 24px;
      bottom: 24px;
      max-width: min(360px, calc(100vw - 32px));
      padding: 12px 16px;
      border: 1px solid #a7f3d0;
      border-radius: 10px;
      background: #ecfdf5;
      box-shadow: 0 10px 28px rgba(15,23,42,.12);
      color: #047857;
      font-size: 13px;
      font-weight: 650;
      opacity: 0;
      pointer-events: none;
      transform: translateY(8px);
      transition: opacity .2s ease, transform .2s ease;
    }
    .toast.visible { opacity: 1; transform: translateY(0); }
    .toast.error { border-color: #fecdd3; background: #fff1f2; color: #be123c; }

    @media (max-width: 1200px) { .stats { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 760px) {
      .topbar-inner { min-height: 60px; padding: 0 16px; }
      .workspace-label { display: none; }
      main { padding: 23px 16px 40px; }
      .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
      .stat-card { padding: 14px; }
      .stat-label { min-height: 34px; font-size: 11px; }
      .stat-value { font-size: 23px; }
      .tabs { margin-right: -16px; padding-right: 16px; }
      .search-form { width: 100%; }
      .packing-bar { padding: 13px; }
      .panel-heading { padding: 14px; }
      .table-wrap { overflow: visible; }
      table { display: block; min-width: 0; }
      thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; }
      tbody { display: grid; gap: 11px; padding: 11px; }
      tbody tr { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 12px; padding: 14px; border: 1px solid var(--border); border-radius: 11px; background: #fff; }
      tbody tr:hover { background: #fff; }
      td { min-width: 0; display: flex; flex-direction: column; align-items: flex-start; gap: 6px; padding: 0; border: 0; overflow-wrap: anywhere; }
      td::before { content: attr(data-label); color: #64748b; font-size: 10px; font-weight: 750; letter-spacing: .04em; text-transform: uppercase; }
      td:nth-child(3), td:nth-child(4), td:nth-child(5), td:nth-child(8) { grid-column: 1 / -1; }
      .phone-actions { white-space: normal; }
      .address { max-width: none; }
      .qty-list { min-width: 0; }
      .note-input { width: 100%; }
      .status-select { max-width: 100%; }
      .pagination { padding: 12px; }
      .pagination nav { align-items: flex-start; flex-direction: column; }
    }
    @media (max-width: 420px) {
      .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .stat-card { padding: 12px; }
      .stat-value { font-size: 21px; }
      .page-description { max-width: 260px; line-height: 1.5; }
      .search-button { padding: 0 11px; }
      .tab { padding: 0 10px; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
<header class="topbar">
  <div class="topbar-inner">
    <a class="brand" href="/dashboard">THERM<span>MOS</span></a>
    <div class="topbar-actions">
      <span class="workspace-label">Cash on Delivery Operations</span>
      <form method="POST" action="/logout">
        @csrf
        <button class="sign-out" type="submit">Sign out</button>
      </form>
    </div>
  </div>
</header>

<main>
  <div class="page-heading">
    <div>
      <p class="eyebrow">Operations overview</p>
      <h1>Orders</h1>
      <p class="page-description">Manage customer orders, confirmations, and deliveries.</p>
    </div>
  </div>

  <section class="stats" aria-label="Order performance">
    <article class="stat-card">
      <span class="stat-label">Total Orders</span>
      <strong class="stat-value" data-stat="total">{{ number_format($stats['total']) }}</strong>
    </article>
    <article class="stat-card">
      <span class="stat-label">New Orders <span>(pending confirmation)</span></span>
      <strong class="stat-value" data-stat="new">{{ number_format($stats['new']) }}</strong>
    </article>
    <article class="stat-card">
      <span class="stat-label">Delivered Orders</span>
      <strong class="stat-value" data-stat="delivered">{{ number_format($stats['delivered']) }}</strong>
    </article>
    <article class="stat-card">
      <span class="stat-label">Confirmed / In-Transit Value (MAD)</span>
      <strong class="stat-value"><span data-stat="confirmed_value">{{ number_format($stats['confirmed_value']) }}</span> <span class="stat-currency">MAD</span></strong>
    </article>
    <article class="stat-card">
      <span class="stat-label">Realized Revenue (MAD)</span>
      <strong class="stat-value"><span data-stat="realized_revenue">{{ number_format($stats['realized_revenue']) }}</span> <span class="stat-currency">MAD</span></strong>
    </article>
  </section>

  <div class="toolbar">
    <nav class="tabs" aria-label="Filter orders by status">
      @php
        $tabs = ['all' => 'All', 'new' => 'New', 'confirmed' => 'Confirmed', 'shipping' => 'Out for Delivery', 'delivered' => 'Delivered', 'canceled' => 'Canceled'];
      @endphp
      @foreach($tabs as $key => $label)
        <a class="tab {{ $activeStatus === $key ? 'active' : '' }}"
           href="/dashboard?status={{ urlencode($key) }}&amp;search={{ urlencode($search) }}"
           aria-current="{{ $activeStatus === $key ? 'page' : 'false' }}">
          {{ $label }}
          <span class="tab-count" data-status-count="{{ $key }}">{{ number_format($statusCounts[$key]) }}</span>
        </a>
      @endforeach
    </nav>
    <div class="search-row">
      <form class="search-form" id="search-form" method="GET" action="/dashboard" role="search">
        <input type="hidden" name="status" value="{{ $activeStatus }}">
        <input class="search-input" id="order-search" type="search" name="search" value="{{ $search }}"
               placeholder="Search name, phone, city or address..." aria-label="Search orders">
        <button class="search-button" type="submit">Search</button>
      </form>
    </div>
  </div>

  @php
    $readyItemCount = array_sum($readyToPack);
  @endphp
  <section class="packing-bar" aria-live="polite">
    <div class="packing-icon" aria-hidden="true">✓</div>
    <div class="packing-copy">
      <h2 class="packing-title">Ready to Pack (Confirmed Orders)</h2>
      <div class="packing-content" id="packing-content">
        @if($readyItemCount > 0)
          <span class="pack-total">{{ $readyItemCount }} items to pack</span>
          @foreach($readyToPack as $color => $quantity)
            <span class="pack-chip" data-pack-color="{{ $color }}">{{ $color }}: {{ $quantity }}</span>
          @endforeach
        @else
          <span class="pack-total">0 items to pack</span>
        @endif
      </div>
    </div>
  </section>

  <section class="panel" aria-label="Orders table">
    <div class="panel-heading">
      <h2>Order management</h2>
      <span class="result-count" id="result-count" data-result-total="{{ $orders->total() }}">{{ $orders->total() }} {{ $orders->total() === 1 ? 'order' : 'orders' }}</span>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>City / Address</th>
            <th>Items</th>
            <th>Total</th>
            <th>Status</th>
            <th>Order note</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="orders-body">
          @forelse($orders as $order)
            @php
              $items = collect($order->quantities ?? [])
                ->filter(fn ($quantity) => (int) $quantity > 0)
                ->map(fn ($quantity, $color) => $color.': '.(int) $quantity)
                ->implode(', ');
              $message = "السلام عليكم {$order->name}، معاك ThermMos. توصلنا بالطلبية ديالك ({$items} - {$order->total} د.م) لـ {$order->city_address}. واش نأكدو الإرسال؟";
              $phoneSearch = preg_replace('/\D+/', '', $order->phone) ?? '';
              $searchText = strtolower(implode(' ', [$order->name, $order->phone, $phoneSearch, $order->city_address]));
            @endphp
            <tr data-order-row data-order-id="{{ $order->id }}" data-search-text="{{ $searchText }}">
              <td class="order-id" data-label="Order">#{{ $order->id }}</td>
              <td data-label="Customer"><span class="customer-name">{{ $order->name }}</span></td>
              <td data-label="Phone">
                <div class="phone-actions">
                  <span class="phone-number" dir="ltr">{{ $order->phone }}</span>
                  @if($order->whatsapp_number)
                    <a class="contact-button whatsapp" target="_blank" rel="noopener noreferrer"
                       href="https://wa.me/{{ $order->whatsapp_number }}?text={{ rawurlencode($message) }}">WhatsApp</a>
                  @endif
                  <a class="contact-button call" href="tel:{{ preg_replace('/[^0-9+]/', '', $order->phone) }}">Call</a>
                </div>
              </td>
              <td data-label="City / Address"><span class="address">{{ $order->city_address }}</span></td>
              <td data-label="Items">
                <div class="qty-list">
                  @forelse($order->quantities ?? [] as $color => $quantity)
                    @if((int) $quantity > 0)
                      <span class="qty-chip">{{ $color }} × {{ $quantity }}</span>
                    @endif
                  @empty
                    <span class="qty-chip">No items</span>
                  @endforelse
                </div>
              </td>
              <td data-label="Total"><span class="order-total">{{ number_format($order->total) }} MAD</span></td>
              <td data-label="Status">
                <select class="status-select status-{{ $order->status }}"
                        data-status-url="/dashboard/orders/{{ $order->id }}/status"
                        data-saved-status="{{ $order->status }}"
                        aria-label="Status for order {{ $order->id }}">
                  @foreach(\App\Models\Order::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                  @endforeach
                </select>
              </td>
              <td data-label="Order note">
                <input class="note-input" type="text" maxlength="1000" value="{{ $order->note }}"
                       data-note-url="/dashboard/orders/{{ $order->id }}/note"
                       data-saved-note="{{ $order->note }}"
                       aria-label="Note for order {{ $order->id }}" placeholder="Add note...">
              </td>
              <td data-label="Created"><time class="date" datetime="{{ $order->created_at?->toIso8601String() }}">{{ $order->created_at?->format('M j, Y H:i') ?? '—' }}</time></td>
              <td data-label="Actions">
                <form method="POST" action="/dashboard/orders/{{ $order->id }}"
                      data-delete-form data-delete-url="/dashboard/orders/{{ $order->id }}"
                      onsubmit="return confirm('Are you sure you want to delete this order?')">
                  @csrf
                  @method('DELETE')
                  <button class="delete-button" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr id="empty-orders-row"><td colspan="10" class="empty">No orders match your filters.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($orders->hasPages())
      <div class="pagination">{{ $orders->links() }}</div>
    @endif
  </section>
</main>

<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script>
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const toast = document.querySelector('#toast');
  let toastTimer;

  function showToast(message, type = 'success') {
    toast.textContent = message;
    toast.classList.toggle('error', type === 'error');
    toast.classList.add('visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove('visible'), 2600);
  }

  function formatNumber(value) {
    return new Intl.NumberFormat('en-US').format(value);
  }

  function refreshSummary(summary) {
    document.querySelector('[data-stat="total"]').textContent = formatNumber(summary.stats.total);
    document.querySelector('[data-stat="new"]').textContent = formatNumber(summary.stats.new);
    document.querySelector('[data-stat="delivered"]').textContent = formatNumber(summary.stats.delivered);
    document.querySelector('[data-stat="confirmed_value"]').textContent = formatNumber(summary.stats.confirmed_value);
    document.querySelector('[data-stat="realized_revenue"]').textContent = formatNumber(summary.stats.realized_revenue);

    for (const [status, count] of Object.entries(summary.statusCounts)) {
      const countElement = document.querySelector(`[data-status-count="${status}"]`);
      if (countElement) countElement.textContent = formatNumber(count);
    }

    const packingContent = document.querySelector('#packing-content');
    packingContent.replaceChildren();
    const entries = Object.entries(summary.readyToPack);
    const itemCount = entries.reduce((sum, [, quantity]) => sum + Number(quantity), 0);
    const total = document.createElement('span');
    total.className = 'pack-total';
    total.textContent = `${formatNumber(itemCount)} items to pack`;
    packingContent.append(total);
    for (const [color, quantity] of entries) {
      const chip = document.createElement('span');
      chip.className = 'pack-chip';
      chip.textContent = `${color}: ${formatNumber(quantity)}`;
      packingContent.append(chip);
    }
  }

  function removeOrderRow(row) {
    const resultCount = document.querySelector('#result-count');
    const total = Math.max(0, Number(resultCount.dataset.resultTotal) - 1);
    resultCount.dataset.resultTotal = String(total);
    resultCount.textContent = `${formatNumber(total)} ${total === 1 ? 'order' : 'orders'}`;
    row.remove();

    updateVisibleOrders();
  }

  function updateVisibleOrders() {
    const query = searchInput.value.trim().toLowerCase();
    let visibleCount = 0;
    document.querySelectorAll('[data-order-row]').forEach((row) => {
      const matches = row.dataset.searchText.includes(query);
      row.hidden = !matches;
      if (matches) visibleCount++;
    });

    let emptyRow = document.querySelector('#empty-orders-row');
    if (visibleCount === 0) {
      if (!emptyRow) {
        emptyRow = document.createElement('tr');
        emptyRow.id = 'empty-orders-row';
        const emptyCell = document.createElement('td');
        emptyCell.className = 'empty';
        emptyCell.colSpan = 10;
        emptyRow.append(emptyCell);
        document.querySelector('#orders-body').append(emptyRow);
      }
      emptyRow.querySelector('.empty').textContent = query
        ? 'No matching orders on this page.'
        : 'No orders match your filters.';
    } else {
      emptyRow?.remove();
    }

    const resultCount = document.querySelector('#result-count');
    if (query) {
      resultCount.textContent = `${formatNumber(visibleCount)} shown on this page`;
    } else {
      const total = Number(resultCount.dataset.resultTotal);
      resultCount.textContent = `${formatNumber(total)} ${total === 1 ? 'order' : 'orders'}`;
    }
  }

  async function sendJson(url, method, payload = null) {
    const response = await fetch(url, {
      method,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      ...(payload === null ? {} : { body: JSON.stringify(payload) }),
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.message || 'The request could not be completed.');
    return result;
  }

  function applyStatusClass(select, status) {
    select.className = `status-select status-${status}`;
  }

  document.querySelectorAll('.status-select').forEach((select) => {
    select.addEventListener('change', async () => {
      const previousStatus = select.dataset.savedStatus;
      applyStatusClass(select, select.value);
      select.disabled = true;
      try {
        const result = await sendJson(select.dataset.statusUrl, 'PATCH', { status: select.value });
        select.dataset.savedStatus = result.status;
        select.value = result.status;
        applyStatusClass(select, result.status);
        refreshSummary(result.summary);
        showToast(result.message);

        const activeStatus = @json($activeStatus);
        if (activeStatus !== 'all' && activeStatus !== result.status) {
          removeOrderRow(select.closest('[data-order-row]'));
        }
      } catch (error) {
        select.value = previousStatus;
        applyStatusClass(select, previousStatus);
        showToast(error instanceof Error ? error.message : 'Status update failed.', 'error');
      } finally {
        select.disabled = false;
      }
    });
  });

  document.querySelectorAll('.note-input').forEach((input) => {
    async function saveNote() {
      if (input.value === input.dataset.savedNote || input.disabled) return;
      const previousNote = input.dataset.savedNote;
      input.disabled = true;
      try {
        const result = await sendJson(input.dataset.noteUrl, 'PATCH', { note: input.value.trim() });
        input.value = input.value.trim();
        input.dataset.savedNote = input.value;
        showToast(result.message);
      } catch (error) {
        input.value = previousNote;
        showToast(error instanceof Error ? error.message : 'Note could not be saved.', 'error');
      } finally {
        input.disabled = false;
      }
    }

    input.addEventListener('blur', saveNote);
    input.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        event.preventDefault();
        input.blur();
      }
    });
  });

  document.querySelectorAll('[data-delete-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
      if (event.defaultPrevented) return;
      event.preventDefault();
      const button = form.querySelector('button');
      button.disabled = true;
      try {
        const result = await sendJson(form.dataset.deleteUrl, 'DELETE');
        const row = form.closest('[data-order-row]');
        removeOrderRow(row);
        refreshSummary(result.summary);
        showToast(result.message);
      } catch (error) {
        button.disabled = false;
        showToast(error instanceof Error ? error.message : 'Order could not be deleted.', 'error');
      }
    });
  });

  const searchInput = document.querySelector('#order-search');
  const searchForm = document.querySelector('#search-form');
  searchInput.addEventListener('input', updateVisibleOrders);
  searchForm.addEventListener('submit', (event) => {
    event.preventDefault();
    updateVisibleOrders();
  });
</script>
</body>
</html>
