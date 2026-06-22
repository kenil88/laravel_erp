@extends('layouts.app')
@section('title', 'العملاء')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">العملاء</h2>
        <p class="text-sm text-gray-500 mt-0.5">{{ $customers->count() }} عميل</p>
    </div>
    <a href="{{ route('customers.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg transition text-sm">
        + عميل جديد
    </a>
</div>

@if($customers->isEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center text-gray-400">
        لا يوجد عملاء بعد.
    </div>
@else
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-right font-semibold">الاسم بالعربي</th>
                        <th class="px-4 py-3 text-right font-semibold">الاسم</th>
                        <th class="px-4 py-3 text-right font-semibold">البريد الإلكتروني</th>
                        <th class="px-4 py-3 text-right font-semibold">رقم الهاتف</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                        <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $customer->name_ar ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $customer->name }}
                            </td>
                            <td class="px-4 py-3 text-gray-600" dir="ltr">
                                {{ $customer->email ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-gray-600 tabular-nums" dir="ltr">
                                {{ $customer->phone ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection
