@extends('layouts.app')
@section('title', 'الفواتير')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">الفواتير</h2>
    <a href="{{ route('invoices.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg transition text-sm">
        + فاتورة جديدة
    </a>
</div>

@if($invoices->isEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center text-gray-400">
        لا توجد فواتير بعد.
    </div>
@else
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-right font-semibold">رقم المستند</th>
                        <th class="px-4 py-3 text-right font-semibold">النوع</th>
                        <th class="px-4 py-3 text-right font-semibold">العميل</th>
                        <th class="px-4 py-3 text-right font-semibold">التاريخ</th>
                        <th class="px-4 py-3 text-right font-semibold">الإجمالي</th>
                        <th class="px-4 py-3 w-16"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                        <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">

                            <td class="px-4 py-3 font-mono text-xs text-gray-700" dir="ltr">
                                {{ $invoice->number }}
                            </td>

                            <td class="px-4 py-3">
                                @if($invoice->document_type === 'invoice')
                                    <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full text-xs font-medium">
                                        فاتورة
                                    </span>
                                @else
                                    <span class="bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full text-xs font-medium">
                                        عرض سعر
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-gray-700">
                                {{ $invoice->customer->name_ar ?? $invoice->customer->name }}
                            </td>

                            <td class="px-4 py-3 text-gray-600 tabular-nums" dir="ltr">
                                {{ $invoice->issue_date->format('Y-m-d') }}
                            </td>

                            <td class="px-4 py-3 font-semibold tabular-nums text-gray-800 text-left">
                                {{ $invoice->grand_total }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('invoices.show', $invoice) }}"
                                   class="text-indigo-600 hover:text-indigo-800 text-xs font-medium transition">
                                    عرض
                                </a>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection
