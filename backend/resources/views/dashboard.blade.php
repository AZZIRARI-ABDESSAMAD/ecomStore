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
    .add-order-button {
      min-height: 42px;
      flex: 0 0 auto;
      padding: 0 15px;
      border: 0;
      border-radius: 9px;
      background: #183154;
      color: #fff;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
    }
    .add-order-button:hover, .search-button:hover { background: #24466f; }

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
    .edit-button { min-height: 32px; padding: 0 9px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; color: #334155; font-size: 12px; font-weight: 650; cursor: pointer; }
    .edit-button:hover { background: #f1f5f9; }
    .action-buttons { display: flex; align-items: center; gap: 6px; }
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

    .order-dialog {
      width: min(620px, calc(100% - 28px));
      max-height: min(90vh, 760px);
      padding: 0;
      border: 1px solid var(--border);
      border-radius: 15px;
      background: #fff;
      color: #0f172a;
      box-shadow: 0 24px 70px rgba(15,23,42,.24);
    }
    .order-dialog::backdrop { background: rgba(15,23,42,.48); backdrop-filter: blur(2px); }
    .dialog-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 20px 22px 15px; border-bottom: 1px solid var(--border); }
    .dialog-heading h2 { margin: 0; color: #1e293b; font-size: 19px; }
    .dialog-heading p { margin: 5px 0 0; color: var(--muted); font-size: 13px; }
    .dialog-close { width: 34px; height: 34px; flex: 0 0 34px; border: 1px solid var(--border); border-radius: 8px; background: #fff; color: #475569; font-size: 20px; line-height: 1; cursor: pointer; }
    .order-form { display: grid; gap: 15px; max-height: calc(90vh - 154px); overflow-y: auto; padding: 18px 22px 22px; }
    .order-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; }
    .form-field { min-width: 0; display: grid; gap: 6px; }
    .form-field.full-width { grid-column: 1 / -1; }
    .form-field > span, .field-legend { color: #334155; font-size: 12px; font-weight: 700; }
    .form-field input, .form-field select, .form-field textarea {
      width: 100%;
      min-height: 40px;
      padding: 8px 10px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      outline: none;
      background: #fff;
      color: #0f172a;
      font-size: 13px;
    }
    .form-field textarea { min-height: 76px; resize: vertical; }
    .form-field input:focus, .form-field select:focus, .form-field textarea:focus { border-color: #7c9bc3; box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
    .item-fieldset { min-width: 0; margin: 0; padding: 0; border: 0; }
    .item-options { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-top: 8px; }
    .item-option { min-width: 0; display: grid; grid-template-columns: auto minmax(0, 1fr) 68px; align-items: center; gap: 8px; padding: 8px; border: 1px solid var(--border); border-radius: 8px; background: #f8fafc; }
    .item-option input[type="checkbox"] { width: 16px; height: 16px; margin: 0; accent-color: #183154; }
    .item-option-name { min-width: 0; color: #334155; font-size: 12px; font-weight: 650; overflow-wrap: anywhere; }
    .item-option input[type="number"] { min-height: 32px; padding: 4px 6px; text-align: center; }
    .dialog-actions { display: flex; justify-content: flex-end; gap: 9px; padding-top: 3px; }
    .dialog-cancel, .dialog-submit { min-height: 40px; padding: 0 15px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; }
    .dialog-cancel { border: 1px solid var(--border); background: #fff; color: #475569; }
    .dialog-submit { min-width: 112px; border: 0; background: #183154; color: #fff; }
    .dialog-submit:disabled { opacity: .65; cursor: wait; }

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
      .search-form { width: auto; flex: 1; }
      .search-row { align-items: stretch; flex-wrap: wrap; }
      .add-order-button { min-height: 40px; }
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
      .order-fields, .item-options { grid-template-columns: minmax(0, 1fr); }
      .dialog-heading { padding: 17px 17px 13px; }
      .order-form { padding: 15px 17px 17px; }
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
      <button class="add-order-button" id="add-order-button" type="button">+ Add Order</button>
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
            <tr data-order-row data-order-id="{{ $order->id }}" data-search-text="{{ $searchText }}"
                data-name="{{ $order->name }}" data-phone="{{ $order->phone }}"
                data-city-address="{{ $order->city_address }}"
                data-quantities="{{ json_encode($order->quantities ?? []) }}"
                data-total="{{ $order->total }}" data-status="{{ $order->status }}"
                data-note="{{ $order->note }}" data-created-at="{{ $order->created_at?->toIso8601String() }}">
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
                <div class="action-buttons">
                  <button class="edit-button" type="button" data-edit-order>Edit</button>
                  <form method="POST" action="/dashboard/orders/{{ $order->id }}"
                        data-delete-form data-delete-url="/dashboard/orders/{{ $order->id }}"
                        onsubmit="return confirm('Are you sure you want to delete this order?')">
                    @csrf
                    @method('DELETE')
                    <button class="delete-button" type="submit">Delete</button>
                  </form>
                </div>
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

<dialog class="order-dialog" id="order-dialog" aria-labelledby="order-dialog-title">
  <div class="dialog-heading">
    <div>
      <h2 id="order-dialog-title">Add Order</h2>
      <p>Enter the customer and delivery details.</p>
    </div>
    <button class="dialog-close" id="close-order-dialog" type="button" aria-label="Close">×</button>
  </div>
  <form class="order-form" id="order-form">
    <div class="order-fields">
      <label class="form-field">
        <span>Customer Name</span>
        <input id="order-name" name="name" type="text" maxlength="120" required>
      </label>
      <label class="form-field">
        <span>Phone Number</span>
        <input id="order-phone" name="phone" type="tel" maxlength="32" required>
      </label>
      <label class="form-field full-width">
        <span>City / Address</span>
        <input id="order-city-address" name="city_address" type="text" maxlength="255" required>
      </label>
      <fieldset class="item-fieldset form-field full-width">
        <legend class="field-legend">Items and quantities</legend>
        <div class="item-options" id="item-options"></div>
      </fieldset>
      <label class="form-field">
        <span>Total Price (MAD)</span>
        <input id="order-total" name="total" type="number" min="0" step="1" value="119" required>
      </label>
      <label class="form-field">
        <span>Status</span>
        <select id="order-status" name="status" required>
          <option value="new">New</option>
          <option value="confirmed" selected>Confirmed</option>
          <option value="shipping">Out for Delivery</option>
          <option value="delivered">Delivered</option>
          <option value="canceled">Canceled</option>
        </select>
      </label>
      <label class="form-field full-width">
        <span>Order Note (optional)</span>
        <textarea id="order-note" name="note" maxlength="1000"></textarea>
      </label>
    </div>
    <div class="dialog-actions">
      <button class="dialog-cancel" id="cancel-order-dialog" type="button">Cancel</button>
      <button class="dialog-submit" id="save-order-button" type="submit">Create Order</button>
    </div>
  </form>
</dialog>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script>
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const toast = document.querySelector('#toast');
  const searchInput = document.querySelector('#order-search');
  const searchForm = document.querySelector('#search-form');
  const ordersBody = document.querySelector('#orders-body');
  const orderDialog = document.querySelector('#order-dialog');
  const orderForm = document.querySelector('#order-form');
  const itemOptions = document.querySelector('#item-options');
  const activeStatus = @json($activeStatus);
  const serverSearch = @json(strtolower($search));
  const manualColors = ['Silver', 'Navy Blue', 'Pink', 'Mint Green', 'Gray', 'Black'];
  const statusLabels = {
    new: 'New',
    confirmed: 'Confirmed',
    shipping: 'Out for Delivery',
    delivered: 'Delivered',
    canceled: 'Canceled',
  };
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

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;',
    })[character]);
  }

  function orderFromRow(row) {
    return {
      id: row.dataset.orderId,
      name: row.dataset.name,
      phone: row.dataset.phone,
      city_address: row.dataset.cityAddress,
      quantities: JSON.parse(row.dataset.quantities || '{}'),
      total: Number(row.dataset.total),
      status: row.dataset.status,
      note: row.dataset.note || '',
      created_at: row.dataset.createdAt || '',
    };
  }

  function getWhatsappNumber(phone) {
    let digits = String(phone).replace(/\D/g, '');
    if (digits.startsWith('00')) digits = digits.slice(2);
    if (digits.startsWith('212')) return /^212[67]\d{8}$/.test(digits) ? digits : '';
    if (digits.startsWith('0')) digits = digits.slice(1);
    return /^[67]\d{8}$/.test(digits) ? `212${digits}` : '';
  }

  function formatDate(value) {
    if (!value) return '—';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '—';
    return new Intl.DateTimeFormat('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
      hourCycle: 'h23',
    }).format(date);
  }

  function renderOrderRow(order) {
    const quantities = order.quantities || {};
    const items = Object.entries(quantities)
      .filter(([, quantity]) => Number(quantity) > 0)
      .map(([color, quantity]) => `${color}: ${quantity}`)
      .join(', ');
    const message = `السلام عليكم ${order.name}، معاك ThermMos. توصلنا بالطلبية ديالك (${items} - ${order.total} د.م) لـ ${order.city_address}. واش نأكدو الإرسال؟`;
    const whatsappNumber = getWhatsappNumber(order.phone);
    const searchText = [order.name, order.phone, String(order.phone).replace(/\D/g, ''), order.city_address]
      .join(' ')
      .toLowerCase();
    const itemChips = Object.entries(quantities)
      .filter(([, quantity]) => Number(quantity) > 0)
      .map(([color, quantity]) => `<span class="qty-chip">${escapeHtml(color)} × ${escapeHtml(quantity)}</span>`)
      .join('');
    const statusOptions = Object.entries(statusLabels)
      .map(([status, label]) => `<option value="${status}" ${order.status === status ? 'selected' : ''}>${label}</option>`)
      .join('');
    const createdAt = order.created_at || new Date().toISOString();
    const row = document.createElement('tr');
    row.dataset.orderRow = '';
    row.dataset.orderId = String(order.id);
    row.dataset.searchText = searchText;
    row.dataset.name = order.name;
    row.dataset.phone = order.phone;
    row.dataset.cityAddress = order.city_address;
    row.dataset.quantities = JSON.stringify(quantities);
    row.dataset.total = String(order.total);
    row.dataset.status = order.status;
    row.dataset.note = order.note || '';
    row.dataset.createdAt = createdAt;
    row.innerHTML = `
      <td class="order-id" data-label="Order">#${escapeHtml(order.id)}</td>
      <td data-label="Customer"><span class="customer-name">${escapeHtml(order.name)}</span></td>
      <td data-label="Phone">
        <div class="phone-actions">
          <span class="phone-number" dir="ltr">${escapeHtml(order.phone)}</span>
          ${whatsappNumber ? `<a class="contact-button whatsapp" target="_blank" rel="noopener noreferrer" href="https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}">WhatsApp</a>` : ''}
          <a class="contact-button call" href="tel:${escapeHtml(String(order.phone).replace(/[^0-9+]/g, ''))}">Call</a>
        </div>
      </td>
      <td data-label="City / Address"><span class="address">${escapeHtml(order.city_address)}</span></td>
      <td data-label="Items"><div class="qty-list">${itemChips || '<span class="qty-chip">No items</span>'}</div></td>
      <td data-label="Total"><span class="order-total">${formatNumber(order.total)} MAD</span></td>
      <td data-label="Status">
        <select class="status-select status-${escapeHtml(order.status)}"
                data-status-url="/dashboard/orders/${escapeHtml(order.id)}/status"
                data-saved-status="${escapeHtml(order.status)}"
                aria-label="Status for order ${escapeHtml(order.id)}">${statusOptions}</select>
      </td>
      <td data-label="Order note">
        <input class="note-input" type="text" maxlength="1000" value="${escapeHtml(order.note || '')}"
               data-note-url="/dashboard/orders/${escapeHtml(order.id)}/note"
               data-saved-note="${escapeHtml(order.note || '')}"
               aria-label="Note for order ${escapeHtml(order.id)}" placeholder="Add note...">
      </td>
      <td data-label="Created"><time class="date" datetime="${escapeHtml(createdAt)}">${escapeHtml(formatDate(createdAt))}</time></td>
      <td data-label="Actions">
        <div class="action-buttons">
          <button class="edit-button" type="button" data-edit-order>Edit</button>
          <form method="POST" action="/dashboard/orders/${escapeHtml(order.id)}"
                data-delete-form data-delete-url="/dashboard/orders/${escapeHtml(order.id)}"
                onsubmit="return confirm('Are you sure you want to delete this order?')">
            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
            <input type="hidden" name="_method" value="DELETE">
            <button class="delete-button" type="submit">Delete</button>
          </form>
        </div>
      </td>`;
    return row;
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
    setResultTotal(-1);
    row.remove();
    updateVisibleOrders();
  }

  function setResultTotal(delta) {
    const resultCount = document.querySelector('#result-count');
    const total = Math.max(0, Number(resultCount.dataset.resultTotal) + delta);
    resultCount.dataset.resultTotal = String(total);
    resultCount.textContent = `${formatNumber(total)} ${total === 1 ? 'order' : 'orders'}`;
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

  function openOrderDialog(order = null) {
    orderForm.reset();
    orderForm.dataset.url = order ? `/dashboard/orders/${order.id}` : '/dashboard/orders';
    orderForm.dataset.method = order ? 'PATCH' : 'POST';
    document.querySelector('#order-dialog-title').textContent = order ? 'Edit Order' : 'Add Order';
    document.querySelector('#save-order-button').textContent = order ? 'Save Changes' : 'Create Order';
    document.querySelector('#order-name').value = order?.name || '';
    document.querySelector('#order-phone').value = order?.phone || '';
    document.querySelector('#order-city-address').value = order?.city_address || '';
    document.querySelector('#order-total').value = order ? order.total : 119;
    document.querySelector('#order-status').value = order?.status || 'confirmed';
    document.querySelector('#order-note').value = order?.note || '';

    const quantities = order?.quantities || { Black: 1 };
    const colors = [...manualColors];
    for (const [color, quantity] of Object.entries(quantities)) {
      if (Number(quantity) > 0 && !colors.includes(color)) colors.push(color);
    }
    itemOptions.replaceChildren();
    colors.forEach((color) => {
      const quantity = Number(quantities[color] || 0);
      const option = document.createElement('div');
      option.className = 'item-option';
      const checkbox = document.createElement('input');
      checkbox.type = 'checkbox';
      checkbox.value = color;
      checkbox.checked = quantity > 0;
      checkbox.setAttribute('aria-label', `Include ${color}`);
      checkbox.dataset.colorCheckbox = '';
      const name = document.createElement('span');
      name.className = 'item-option-name';
      name.textContent = color;
      const quantityInput = document.createElement('input');
      quantityInput.type = 'number';
      quantityInput.min = '1';
      quantityInput.max = '10';
      quantityInput.step = '1';
      quantityInput.value = String(quantity || 1);
      quantityInput.disabled = quantity === 0;
      quantityInput.setAttribute('aria-label', `${color} quantity`);
      quantityInput.dataset.colorQuantity = color;
      checkbox.addEventListener('change', () => {
        quantityInput.disabled = !checkbox.checked;
        if (checkbox.checked && !quantityInput.value) quantityInput.value = '1';
      });
      option.append(checkbox, name, quantityInput);
      itemOptions.append(option);
    });

    orderDialog.showModal();
  }

  function readOrderForm() {
    const quantities = {};
    itemOptions.querySelectorAll('[data-color-checkbox]').forEach((checkbox) => {
      const quantityInput = itemOptions.querySelector(`[data-color-quantity="${CSS.escape(checkbox.value)}"]`);
      quantities[checkbox.value] = checkbox.checked ? Number(quantityInput.value) : 0;
    });
    return {
      name: document.querySelector('#order-name').value.trim(),
      phone: document.querySelector('#order-phone').value.trim(),
      city_address: document.querySelector('#order-city-address').value.trim(),
      quantities,
      total: Number(document.querySelector('#order-total').value),
      status: document.querySelector('#order-status').value,
      note: document.querySelector('#order-note').value.trim(),
    };
  }

  function matchesServerFilter(order) {
    if (activeStatus !== 'all' && order.status !== activeStatus) return false;
    const searchText = [order.name, order.phone, String(order.phone).replace(/\D/g, ''), order.city_address]
      .join(' ')
      .toLowerCase();
    return searchText.includes(serverSearch);
  }

  function updateOrderRow(previousRow, order) {
    const previouslyMatched = matchesServerFilter(orderFromRow(previousRow));
    const currentlyMatches = matchesServerFilter(order);
    if (previouslyMatched !== currentlyMatches) setResultTotal(currentlyMatches ? 1 : -1);
    if (currentlyMatches) {
      previousRow.replaceWith(renderOrderRow(order));
    } else {
      previousRow.remove();
    }
    updateVisibleOrders();
  }

  document.querySelector('#add-order-button').addEventListener('click', () => openOrderDialog());
  document.querySelector('#close-order-dialog').addEventListener('click', () => orderDialog.close());
  document.querySelector('#cancel-order-dialog').addEventListener('click', () => orderDialog.close());

  orderForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!orderForm.reportValidity()) return;
    const payload = readOrderForm();
    if (!Object.values(payload.quantities).some((quantity) => quantity > 0)) {
      showToast('Select at least one product.', 'error');
      return;
    }

    const saveButton = document.querySelector('#save-order-button');
    saveButton.disabled = true;
    try {
      const result = await sendJson(orderForm.dataset.url, orderForm.dataset.method, payload);
      refreshSummary(result.summary);
      if (orderForm.dataset.method === 'POST') {
        if (matchesServerFilter(result.order)) {
          ordersBody.querySelector('#empty-orders-row')?.remove();
          ordersBody.prepend(renderOrderRow(result.order));
          setResultTotal(1);
        }
        updateVisibleOrders();
      } else {
        const row = ordersBody.querySelector(`[data-order-id="${CSS.escape(String(result.order.id))}"]`);
        if (row) updateOrderRow(row, result.order);
      }
      orderDialog.close();
      showToast(result.message);
    } catch (error) {
      showToast(error instanceof Error ? error.message : 'Order could not be saved.', 'error');
    } finally {
      saveButton.disabled = false;
    }
  });

  ordersBody.addEventListener('click', (event) => {
    const editButton = event.target.closest('[data-edit-order]');
    if (editButton) openOrderDialog(orderFromRow(editButton.closest('[data-order-row]')));
  });

  ordersBody.addEventListener('change', async (event) => {
    const select = event.target.closest('.status-select');
    if (!select) return;
    const previousStatus = select.dataset.savedStatus;
    applyStatusClass(select, select.value);
    select.disabled = true;
    try {
      const result = await sendJson(select.dataset.statusUrl, 'PATCH', { status: select.value });
      select.dataset.savedStatus = result.status;
      select.value = result.status;
      applyStatusClass(select, result.status);
      select.closest('[data-order-row]').dataset.status = result.status;
      refreshSummary(result.summary);
      showToast(result.message);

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

  async function saveNote(input) {
    if (input.value === input.dataset.savedNote || input.disabled) return;
    const previousNote = input.dataset.savedNote;
    input.disabled = true;
    try {
      const result = await sendJson(input.dataset.noteUrl, 'PATCH', { note: input.value.trim() });
      input.value = input.value.trim();
      input.dataset.savedNote = input.value;
      input.closest('[data-order-row]').dataset.note = input.value;
      showToast(result.message);
    } catch (error) {
      input.value = previousNote;
      showToast(error instanceof Error ? error.message : 'Note could not be saved.', 'error');
    } finally {
      input.disabled = false;
    }
  }

  ordersBody.addEventListener('focusout', (event) => {
    const noteInput = event.target.closest('.note-input');
    if (noteInput) saveNote(noteInput);
  });

  ordersBody.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && event.target.matches('.note-input')) {
      event.preventDefault();
      event.target.blur();
    }
  });

  ordersBody.addEventListener('submit', async (event) => {
    const form = event.target.closest('[data-delete-form]');
    if (!form || event.defaultPrevented) return;
    event.preventDefault();
    const button = form.querySelector('button');
    button.disabled = true;
    try {
      const result = await sendJson(form.dataset.deleteUrl, 'DELETE');
      removeOrderRow(form.closest('[data-order-row]'));
      refreshSummary(result.summary);
      showToast(result.message);
    } catch (error) {
      button.disabled = false;
      showToast(error instanceof Error ? error.message : 'Order could not be deleted.', 'error');
    }
  });

  searchInput.addEventListener('input', updateVisibleOrders);
  searchForm.addEventListener('submit', (event) => {
    event.preventDefault();
    updateVisibleOrders();
  });
</script>
</body>
</html>
