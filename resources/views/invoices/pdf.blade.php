<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
<meta charset="UTF-8">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: xbriyaz;
    direction: rtl;
    font-size: 11pt;
    color: #1f2937;
}

/* ── Header ─────────────────────────────────────── */
.header {
    width: 100%;
    border-bottom: 2.5pt solid #4f46e5;
    padding-bottom: 10px;
    margin-bottom: 18px;
}
.header td { vertical-align: middle; }
.app-title {
    font-size: 20pt;
    font-weight: bold;
    color: #4f46e5;
}
.doc-number {
    font-size: 13pt;
    font-weight: bold;
    text-align: left;
    direction: ltr;
    color: #111;
}
.doc-type-badge {
    font-size: 9pt;
    color: #6b7280;
    text-align: left;
    direction: ltr;
}

/* ── Customer info ───────────────────────────────── */
.info-box {
    width: 100%;
    margin-bottom: 18px;
    border: 1pt solid #e5e7eb;
    border-radius: 4pt;
}
.info-box td {
    padding: 8px 12px;
    vertical-align: top;
}
.info-label {
    font-size: 8.5pt;
    color: #6b7280;
    margin-bottom: 3px;
}
.info-value {
    font-size: 11pt;
    font-weight: bold;
}

/* ── Items table ─────────────────────────────────── */
.items {
    width: 100%;
    border-collapse: collapse;
    direction: rtl;
    margin-bottom: 20px;
}
.items thead tr {
    background-color: #4f46e5;
}
.items th {
    color: #ffffff;
    padding: 8pt 9pt;
    text-align: right;
    font-size: 9.5pt;
    font-weight: bold;
}
.items tbody tr { }
.items tbody tr:nth-child(even) td {
    background-color: #f9fafb;
}
.items td {
    padding: 7pt 9pt;
    border-bottom: 0.5pt solid #e5e7eb;
    font-size: 10pt;
    text-align: right;
}
.items td.num {
    direction: ltr;
    text-align: right;
}

/* ── Totals ──────────────────────────────────────── */
.totals-outer {
    width: 100%;
}
.totals-inner {
    width: 100%;
    border-collapse: collapse;
    direction: rtl;
}
.totals-inner td {
    padding: 5pt 8pt;
    font-size: 10.5pt;
}
.totals-inner .sep td {
    border-top: 0.5pt solid #e5e7eb;
}
.totals-inner .grand td {
    border-top: 2pt solid #4f46e5;
    font-size: 13pt;
    font-weight: bold;
    color: #4f46e5;
    padding-top: 8pt;
}
.totals-inner td.num {
    direction: ltr;
    text-align: right;
}
.red  { color: #dc2626; }
.green { color: #059669; }

/* ── Notes ───────────────────────────────────────── */
.notes {
    font-size: 10pt;
    color: #4b5563;
    margin-bottom: 16px;
    padding: 8px 10px;
    border-right: 3pt solid #c7d2fe;
    background-color: #eef2ff;
}
</style>
</head>
<body>

{{-- ── Header ──────────────────────────────────────────────── --}}
<table class="header">
  <tr>
    <td class="app-title">فواتير عربي</td>
    <td>
      <div class="doc-number">{{ $invoice->number }}</div>
      <div class="doc-type-badge">
        {{ $invoice->document_type === 'invoice' ? 'فاتورة' : 'عرض سعر' }}
      </div>
    </td>
  </tr>
</table>

{{-- ── Customer / date block ───────────────────────────────── --}}
<table class="info-box">
  <tr>
    <td width="40%">
      <div class="info-label">العميل</div>
      <div class="info-value">
        {{ $invoice->customer->name_ar ?? $invoice->customer->name }}
      </div>
    </td>
    <td width="30%">
      <div class="info-label">نوع المستند</div>
      <div class="info-value">
        {{ $invoice->document_type === 'invoice' ? 'فاتورة' : 'عرض سعر' }}
      </div>
    </td>
    <td width="30%">
      <div class="info-label">تاريخ الإصدار</div>
      <div class="info-value" style="direction:ltr; text-align:right;">
        {{ $invoice->issue_date->format('Y-m-d') }}
      </div>
    </td>
  </tr>
</table>

{{-- ── Notes ───────────────────────────────────────────────── --}}
@if($invoice->notes)
<div class="notes">
  <strong>ملاحظات: </strong>{{ $invoice->notes }}
</div>
@endif

{{-- ── Items table ─────────────────────────────────────────── --}}
<table class="items">
  <thead>
    <tr>
      <th style="width:34%">الوصف</th>
      <th style="width:12%">الكمية</th>
      <th style="width:14%">سعر الوحدة</th>
      <th style="width:12%">الخصم %</th>
      <th style="width:12%">الضريبة %</th>
      <th style="width:16%">الإجمالي</th>
    </tr>
  </thead>
  <tbody>
    @foreach($invoice->items as $item)
    <tr>
      <td>{{ $item->description }}</td>
      <td class="num">{{ number_format((float) $item->quantity, 2) }}</td>
      <td class="num">{{ number_format((float) $item->unit_price, 2) }}</td>
      <td class="num">{{ number_format((float) $item->discount_percent, 2) }}</td>
      <td class="num">{{ number_format((float) $item->tax_percent, 2) }}</td>
      <td class="num" style="font-weight:bold;">
        {{ number_format((float) $item->line_total, 2) }}
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

{{-- ── Totals ───────────────────────────────────────────────── --}}
<table class="totals-outer">
  <tr>
    <td width="52%">&nbsp;</td>
    <td width="48%">
      <table class="totals-inner">
        <tr class="sep">
          <td>المجموع الفرعي</td>
          <td class="num">{{ number_format((float) $invoice->subtotal, 2) }}</td>
        </tr>
        <tr class="sep red">
          <td>إجمالي الخصم</td>
          <td class="num">{{ number_format((float) $invoice->discount_total, 2) }}</td>
        </tr>
        <tr class="sep green">
          <td>إجمالي الضريبة</td>
          <td class="num">{{ number_format((float) $invoice->tax_total, 2) }}</td>
        </tr>
        <tr class="grand">
          <td>الإجمالي الكلي</td>
          <td class="num">{{ number_format((float) $invoice->grand_total, 2) }}</td>
        </tr>
      </table>
    </td>
  </tr>
</table>

</body>
</html>
