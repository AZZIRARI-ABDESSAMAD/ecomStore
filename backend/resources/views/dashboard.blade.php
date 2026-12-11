<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>لوحة تحكم ThermMos</title>
  <style>
    :root{--navy:#183154;--green:#72a3a1;--line:#e4e9e5;--bg:#f4f6f4}
    *{box-sizing:border-box}body{margin:0;background:var(--bg);font-family:Tahoma,Arial;color:#33423a}
    .shell{display:grid;grid-template-columns:230px 1fr;min-height:100vh}
    aside{background:var(--navy);color:#fff;padding:24px 18px}aside h1{margin:0 0 28px;font-size:20px}aside h1 span{color:#9bc5c3}
    aside a,aside button{display:block;width:100%;border:0;border-radius:9px;padding:12px 14px;background:rgba(255,255,255,.08);color:#fff;text-decoration:none;font:inherit;text-align:right;cursor:pointer}
    main{padding:28px}.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}.top h2{margin:0;color:var(--navy)}
    .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px}.stat{background:#fff;border:1px solid var(--line);border-radius:13px;padding:18px}.stat span{display:block;color:#88958e;font-size:13px}.stat strong{display:block;margin-top:8px;color:var(--navy);font-size:25px}
    .card{background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:980px}th,td{padding:13px 12px;border-bottom:1px solid var(--line);text-align:right;font-size:13px}th{background:#fafbfa;color:#728078}
    .status{border:1px solid var(--line);border-radius:7px;background:#fff;padding:7px 8px;font:inherit}.actions{display:flex;gap:6px}.actions button{border:0;border-radius:7px;padding:8px 10px;cursor:pointer;font:inherit}.save{background:#183154;color:#fff}.delete{background:#fff0ee;color:#ad4b43}
    .qty{display:flex;flex-wrap:wrap;gap:5px}.qty span{padding:4px 7px;border-radius:99px;background:#edf3f1;font-size:12px}
    .empty{text-align:center;padding:50px;color:#8b9690}.pagination{padding:14px}
    @media(max-width:900px){.shell{grid-template-columns:1fr}aside{display:flex;justify-content:space-between;align-items:center}.stats{grid-template-columns:repeat(2,1fr)}main{padding:18px}.top{align-items:flex-start}.top h2{font-size:20px}}
  </style>
</head>
<body>
<div class="shell">
  <aside>
    <h1>THERM<span>MOS</span></h1>
    <a href="/dashboard">الطلبات والإحصائيات</a>
  </aside>
  <main>
    <div class="top">
      <h2>لوحة المتابعة</h2>
      <form method="POST" action="/logout">@csrf<button type="submit">تسجيل الخروج</button></form>
    </div>
    <section class="stats">
      <div class="stat"><span>جميع الطلبات</span><strong>{{ $stats['total'] }}</strong></div>
      <div class="stat"><span>طلبات جديدة</span><strong>{{ $stats['new'] }}</strong></div>
      <div class="stat"><span>تم التوصيل</span><strong>{{ $stats['delivered'] }}</strong></div>
      <div class="stat"><span>المجموع المحقق</span><strong>{{ number_format($stats['revenue']) }} د.م</strong></div>
    </section>
    <section class="card">
      <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>الزبون</th><th>الهاتف</th><th>المدينة والعنوان</th><th>الألوان والكمية</th><th>المجموع</th><th>الحالة</th><th>التاريخ</th><th>إجراء</th></tr></thead>
          <tbody>
          @forelse($orders as $order)
            <tr>
              <td>{{ $order->id }}</td>
              <td><strong>{{ $order->name }}</strong></td>
              <td dir="ltr">{{ $order->phone }}</td>
              <td>{{ $order->city_address }}</td>
              <td><div class="qty">
                @foreach($order->quantities as $color => $quantity)
                  @if($quantity > 0)<span>{{ $color }} × {{ $quantity }}</span>@endif
                @endforeach
              </div></td>
              <td><strong>{{ $order->total }} د.م</strong></td>
              <td>
                <form method="POST" action="/dashboard/orders/{{ $order->id }}/status">
                  @csrf @method('PATCH')
                  <select class="status" name="status">
                    @foreach(['new'=>'جديد','confirmed'=>'تم التأكيد','shipped'=>'في الطريق','delivered'=>'تم التوصيل','cancelled'=>'ملغى'] as $value=>$label)
                      <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                    @endforeach
                  </select>
                  <button class="save" type="submit" style="margin-right:6px">حفظ</button>
                </form>
              </td>
              <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
              <td><div class="actions">
                  <form method="POST" action="/dashboard/orders/{{ $order->id }}">
                    @csrf @method('DELETE')
                    <button class="delete" type="submit" onclick="return confirm('حذف هذا الطلب؟')">حذف</button>
                  </form>
                </div></td>
            </tr>
          @empty
            <tr><td colspan="9" class="empty">لا توجد طلبات حتى الآن.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
      <div class="pagination">{{ $orders->links() }}</div>
    </section>
  </main>
</div>
</body>
</html>
