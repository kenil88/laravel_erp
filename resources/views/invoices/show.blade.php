@extends('layouts.app')
@section('title', $invoice->number)

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800" dir="ltr">{{ $invoice->number }}</h2>
        <p class="text-sm text-gray-500 mt-0.5">
            {{ $invoice->document_type === 'invoice' ? 'فاتورة' : 'عرض سعر' }}
        </p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('invoices.pdf', $invoice) }}"
           target="_blank"
           class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg transition text-sm">
            معاينة PDF
        </a>
        <a href="{{ route('invoices.index') }}"
           class="text-sm text-indigo-600 hover:text-indigo-800 font-medium transition">
            الفواتير ←
        </a>
    </div>
</div>

{{-- Info card --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <div>
            <p class="text-gray-500 mb-1">العميل</p>
            <p class="font-semibold text-gray-800">
                {{ $invoice->customer->name_ar ?? $invoice->customer->name }}
            </p>
        </div>
        <div>
            <p class="text-gray-500 mb-1">نوع المستند</p>
            <p class="font-semibold text-gray-800">
                {{ $invoice->document_type === 'invoice' ? 'فاتورة' : 'عرض سعر' }}
            </p>
        </div>
        <div>
            <p class="text-gray-500 mb-1">تاريخ الإصدار</p>
            <p class="font-semibold text-gray-800 tabular-nums" dir="ltr">
                {{ $invoice->issue_date->format('Y-m-d') }}
            </p>
        </div>
    </div>
    @if($invoice->notes)
        <div class="mt-4 pt-4 border-t border-gray-100 text-sm">
            <p class="text-gray-500 mb-1">ملاحظات</p>
            <p class="text-gray-700">{{ $invoice->notes }}</p>
        </div>
    @endif
</div>

{{-- Items table --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[600px]">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-right font-semibold w-9">#</th>
                    <th class="px-4 py-3 text-right font-semibold">الوصف</th>
                    <th class="px-4 py-3 text-right font-semibold w-24">الكمية</th>
                    <th class="px-4 py-3 text-right font-semibold w-28">سعر الوحدة</th>
                    <th class="px-4 py-3 text-right font-semibold w-24">الخصم %</th>
                    <th class="px-4 py-3 text-right font-semibold w-24">الضريبة %</th>
                    <th class="px-4 py-3 text-right font-semibold w-28">الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $i => $item)
                    <tr class="border-b border-gray-100 last:border-0">
                        <td class="px-4 py-3 text-gray-400 text-center text-xs">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 text-gray-800">{{ $item->description }}</td>
                        <td class="px-4 py-3 text-left tabular-nums text-gray-700">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 text-left tabular-nums text-gray-700">{{ $item->unit_price }}</td>
                        <td class="px-4 py-3 text-left tabular-nums text-gray-700">{{ $item->discount_percent }}</td>
                        <td class="px-4 py-3 text-left tabular-nums text-gray-700">{{ $item->tax_percent }}</td>
                        <td class="px-4 py-3 text-left font-semibold tabular-nums text-gray-800">{{ $item->line_total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Totals --}}
<div class="flex">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 w-80 text-sm">

        <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
            <span class="text-gray-600">المجموع الفرعي</span>
            <span class="font-semibold tabular-nums text-gray-800">{{ $invoice->subtotal }}</span>
        </div>

        <div class="flex justify-between items-center py-2.5 border-b border-gray-100 text-red-600">
            <span>إجمالي الخصم</span>
            <span class="font-semibold tabular-nums">− {{ $invoice->discount_total }}</span>
        </div>

        <div class="flex justify-between items-center py-2.5 border-b border-gray-100 text-emerald-600">
            <span>إجمالي الضريبة</span>
            <span class="font-semibold tabular-nums">+ {{ $invoice->tax_total }}</span>
        </div>

        <div class="flex justify-between items-center pt-3 text-base font-bold text-indigo-700">
            <span>الإجمالي الكلي</span>
            <span class="tabular-nums text-lg">{{ $invoice->grand_total }}</span>
        </div>

    </div>
</div>

@endsection
