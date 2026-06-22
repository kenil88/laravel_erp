<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'document_type'            => ['required', 'in:invoice,quotation'],
            'customer_id'              => ['required', 'exists:customers,id'],
            'issue_date'               => ['required', 'date'],
            'notes'                    => ['nullable', 'string'],
            'items'                    => ['required', 'array', 'min:1'],
            'items.*.description'      => ['required', 'string', 'max:255'],
            'items.*.quantity'         => ['required', 'numeric', 'min:0'],
            'items.*.unit_price'       => ['required', 'numeric', 'min:0'],
            'items.*.discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.tax_percent'      => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'document_type'            => 'نوع المستند',
            'customer_id'              => 'العميل',
            'issue_date'               => 'تاريخ الإصدار',
            'notes'                    => 'الملاحظات',
            'items'                    => 'البنود',
            'items.*.description'      => 'الوصف',
            'items.*.quantity'         => 'الكمية',
            'items.*.unit_price'       => 'سعر الوحدة',
            'items.*.discount_percent' => 'نسبة الخصم',
            'items.*.tax_percent'      => 'نسبة الضريبة',
        ];
    }

    public function messages(): array
    {
        return [
            'document_type.required'       => 'يرجى اختيار نوع المستند.',
            'document_type.in'             => 'نوع المستند غير صالح.',
            'customer_id.required'         => 'يرجى اختيار العميل.',
            'customer_id.exists'           => 'العميل المحدد غير موجود.',
            'issue_date.required'          => 'تاريخ الإصدار مطلوب.',
            'issue_date.date'              => 'صيغة تاريخ الإصدار غير صحيحة.',
            'items.required'               => 'يجب إضافة بند واحد على الأقل.',
            'items.min'                    => 'يجب إضافة بند واحد على الأقل.',
            'items.*.description.required' => 'وصف البند مطلوب.',
            'items.*.quantity.required'    => 'الكمية مطلوبة.',
            'items.*.quantity.numeric'     => 'الكمية يجب أن تكون رقماً.',
            'items.*.quantity.min'         => 'الكمية يجب أن تكون صفراً أو أكثر.',
            'items.*.unit_price.required'  => 'سعر الوحدة مطلوب.',
            'items.*.unit_price.numeric'   => 'سعر الوحدة يجب أن يكون رقماً.',
            'items.*.unit_price.min'       => 'سعر الوحدة يجب أن يكون صفراً أو أكثر.',
            'items.*.discount_percent.max' => 'نسبة الخصم لا يمكن أن تتجاوز 100.',
            'items.*.tax_percent.max'      => 'نسبة الضريبة لا يمكن أن تتجاوز 100.',
        ];
    }
}
