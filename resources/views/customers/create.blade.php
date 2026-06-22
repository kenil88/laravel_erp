@extends('layouts.app')
@section('title', 'عميل جديد')

@section('content')
<form method="POST" action="{{ route('customers.store') }}">
    @csrf

    {{-- Page heading + save button --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">عميل جديد</h2>
        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm">
            حفظ
        </button>
    </div>

    {{-- Validation error summary (only shows if there are errors not shown inline) --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-800 rounded-lg px-4 py-3 mb-6 text-sm">
            يرجى تصحيح الأخطاء أدناه.
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Name (Latin) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    الاسم
                    <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500
                              {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                       placeholder="Al Noor Trading">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Name (Arabic) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">الاسم بالعربي</label>
                <input type="text" name="name_ar" value="{{ old('name_ar') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500
                              {{ $errors->has('name_ar') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                       placeholder="شركة النور للتجارة">
                @error('name_ar')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" dir="ltr"
                       class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500
                              {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                       placeholder="info@example.com">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">رقم الهاتف</label>
                <input type="text" name="phone" value="{{ old('phone') }}" dir="ltr"
                       class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500
                              {{ $errors->has('phone') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                       placeholder="+966 5X XXX XXXX">
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Address --}}
        <div class="mt-5">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">العنوان</label>
            <textarea name="address" rows="2"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none
                             {{ $errors->has('address') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                      placeholder="المدينة، المنطقة، الدولة">{{ old('address') }}</textarea>
            @error('address')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

    </div>

</form>
@endsection
