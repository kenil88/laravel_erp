@extends('layouts.app')
@section('title', 'فاتورة جديدة')

@section('content')
<div x-data="invoiceForm()" x-cloak>

    <form method="POST" action="{{ route('invoices.store') }}">
        @csrf

        {{-- Page heading + save button --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">فاتورة جديدة</h2>
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                حفظ الفاتورة
            </button>
        </div>

        {{-- Header fields --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">نوع المستند</label>
                    <select name="document_type"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        <option value="invoice">فاتورة</option>
                        <option value="quotation">عرض سعر</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">العميل</label>
                    <select name="customer_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        <option value="">— اختر العميل —</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                @selected($customer->id == $selectedCustomerId)>
                                {{ $customer->name_ar ?? $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">تاريخ الإصدار</label>
                    <input type="date" name="issue_date" value="{{ date('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           dir="ltr">
                </div>

            </div>

            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">ملاحظات</label>
                <textarea name="notes" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none"
                          placeholder="ملاحظات اختيارية…"></textarea>
            </div>
        </div>

        {{-- Items table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[700px]">
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-600">
                        <tr>
                            <th class="px-3 py-3 text-right font-semibold w-9">#</th>
                            <th class="px-3 py-3 text-right font-semibold">الوصف</th>
                            <th class="px-3 py-3 text-right font-semibold w-24">الكمية</th>
                            <th class="px-3 py-3 text-right font-semibold w-28">سعر الوحدة</th>
                            <th class="px-3 py-3 text-right font-semibold w-24">الخصم %</th>
                            <th class="px-3 py-3 text-right font-semibold w-24">الضريبة %</th>
                            <th class="px-3 py-3 text-right font-semibold w-28">الإجمالي</th>
                            <th class="px-3 py-3 w-10"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr class="border-b border-gray-100 hover:bg-gray-50/60 transition-colors">

                                {{-- Row number --}}
                                <td class="px-3 py-2 text-gray-400 text-center text-xs" x-text="index + 1"></td>

                                {{-- Description --}}
                                <td class="px-2 py-2">
                                    <input type="text"
                                           :name="'items[' + index + '][description]'"
                                           x-model="item.description"
                                           class="w-full border border-gray-200 rounded-md px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-400 focus:border-indigo-400"
                                           placeholder="وصف البند">
                                </td>

                                {{-- Quantity --}}
                                <td class="px-2 py-2">
                                    <input type="number"
                                           :name="'items[' + index + '][quantity]'"
                                           x-model="item.quantity"
                                           min="0" step="0.01" dir="ltr"
                                           class="w-full border border-gray-200 rounded-md px-2.5 py-1.5 text-sm text-left focus:outline-none focus:ring-1 focus:ring-indigo-400 focus:border-indigo-400"
                                           placeholder="0">
                                </td>

                                {{-- Unit price --}}
                                <td class="px-2 py-2">
                                    <input type="number"
                                           :name="'items[' + index + '][unit_price]'"
                                           x-model="item.unit_price"
                                           min="0" step="0.01" dir="ltr"
                                           class="w-full border border-gray-200 rounded-md px-2.5 py-1.5 text-sm text-left focus:outline-none focus:ring-1 focus:ring-indigo-400 focus:border-indigo-400"
                                           placeholder="0.00">
                                </td>

                                {{-- Discount % --}}
                                <td class="px-2 py-2">
                                    <input type="number"
                                           :name="'items[' + index + '][discount_percent]'"
                                           x-model="item.discount_percent"
                                           min="0" max="100" step="0.01" dir="ltr"
                                           class="w-full border border-gray-200 rounded-md px-2.5 py-1.5 text-sm text-left focus:outline-none focus:ring-1 focus:ring-indigo-400 focus:border-indigo-400"
                                           placeholder="0">
                                </td>

                                {{-- Tax % --}}
                                <td class="px-2 py-2">
                                    <input type="number"
                                           :name="'items[' + index + '][tax_percent]'"
                                           x-model="item.tax_percent"
                                           min="0" max="100" step="0.01" dir="ltr"
                                           class="w-full border border-gray-200 rounded-md px-2.5 py-1.5 text-sm text-left focus:outline-none focus:ring-1 focus:ring-indigo-400 focus:border-indigo-400"
                                           placeholder="0">
                                </td>

                                {{-- Line total (read-only) --}}
                                <td class="px-3 py-2 text-left font-semibold text-gray-700 tabular-nums"
                                    x-text="calcLine(item).lineTotal.toFixed(2)">
                                </td>

                                {{-- Remove row --}}
                                <td class="px-2 py-2 text-center">
                                    <button type="button"
                                            @click="removeItem(index)"
                                            :disabled="items.length === 1"
                                            class="text-red-400 hover:text-red-600 disabled:opacity-25 disabled:cursor-not-allowed text-xl leading-none font-light transition-colors"
                                            title="حذف البند">&times;</button>
                                </td>

                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            {{-- Add row button --}}
            <div class="px-4 py-3 border-t border-gray-100 bg-gray-50/50">
                <button type="button" @click="addItem()"
                        class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1.5 transition-colors">
                    <span class="text-base leading-none">+</span>
                    إضافة بند
                </button>
            </div>
        </div>

        {{-- Totals panel --}}
        <div class="flex">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 w-80 text-sm">

                <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
                    <span class="text-gray-600">المجموع الفرعي</span>
                    <span x-text="subtotal.toFixed(2)" class="font-semibold tabular-nums text-gray-800"></span>
                </div>

                <div class="flex justify-between items-center py-2.5 border-b border-gray-100 text-red-600">
                    <span>إجمالي الخصم</span>
                    <span x-text="'− ' + discountTotal.toFixed(2)" class="font-semibold tabular-nums"></span>
                </div>

                <div class="flex justify-between items-center py-2.5 border-b border-gray-100 text-emerald-600">
                    <span>إجمالي الضريبة</span>
                    <span x-text="'+ ' + taxTotal.toFixed(2)" class="font-semibold tabular-nums"></span>
                </div>

                <div class="flex justify-between items-center pt-3 text-base font-bold text-indigo-700">
                    <span>الإجمالي الكلي</span>
                    <span x-text="grandTotal.toFixed(2)" class="tabular-nums text-lg"></span>
                </div>

            </div>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
function invoiceForm() {
    const round2 = n => Math.round((Number(n || 0) + Number.EPSILON) * 100) / 100;

    function emptyItem() {
        return { description: '', quantity: '', unit_price: '', discount_percent: '', tax_percent: '' };
    }

    return {
        items: [emptyItem(), emptyItem()],

        calcLine(item) {
            const lineSubtotal    = round2(Number(item.quantity || 0) * Number(item.unit_price || 0));
            const lineDiscountAmt = round2(lineSubtotal * (Number(item.discount_percent || 0) / 100));
            const taxable         = round2(lineSubtotal - lineDiscountAmt);
            const lineTaxAmt      = round2(taxable * (Number(item.tax_percent || 0) / 100));
            const lineTotal       = round2(taxable + lineTaxAmt);
            return { lineSubtotal, lineDiscountAmt, taxable, lineTaxAmt, lineTotal };
        },

        get subtotal() {
            return round2(this.items.reduce((s, i) => s + this.calcLine(i).lineSubtotal, 0));
        },
        get discountTotal() {
            return round2(this.items.reduce((s, i) => s + this.calcLine(i).lineDiscountAmt, 0));
        },
        get taxTotal() {
            return round2(this.items.reduce((s, i) => s + this.calcLine(i).lineTaxAmt, 0));
        },
        get grandTotal() {
            return round2(this.items.reduce((s, i) => s + this.calcLine(i).lineTotal, 0));
        },

        addItem() {
            this.items.push(emptyItem());
        },

        removeItem(index) {
            if (this.items.length > 1) this.items.splice(index, 1);
        },
    };
}
</script>
@endpush
