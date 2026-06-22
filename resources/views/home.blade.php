@extends('layouts.app')

@section('title', 'الرئيسية — فواتير عربي')

@section('content')
<div class="text-center py-20">
    <h1 class="text-4xl font-bold text-indigo-700 mb-3">نظام الفواتير العربي</h1>
    <p class="text-gray-500 text-lg mb-8">إنشاء فواتير وعروض أسعار باللغة العربية بسرعة واحترافية</p>
    <div class="flex justify-center gap-4">
        <a href="{{ route('invoices.create') }}"
           class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg transition">
            + فاتورة جديدة
        </a>
        <a href="{{ route('customers.create') }}"
           class="border border-indigo-600 text-indigo-600 hover:bg-indigo-50 font-semibold px-6 py-3 rounded-lg transition">
            + عميل جديد
        </a>
    </div>
</div>
@endsection
