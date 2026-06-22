<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'email'   => ['nullable', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'    => 'الاسم',
            'name_ar' => 'الاسم بالعربي',
            'email'   => 'البريد الإلكتروني',
            'phone'   => 'رقم الهاتف',
            'address' => 'العنوان',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'حقل الاسم مطلوب.',
            'name.max'      => 'الاسم يجب ألا يتجاوز 255 حرفاً.',
            'name_ar.max'   => 'الاسم بالعربي يجب ألا يتجاوز 255 حرفاً.',
            'email.email'   => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.max'     => 'البريد الإلكتروني يجب ألا يتجاوز 255 حرفاً.',
            'phone.max'     => 'رقم الهاتف يجب ألا يتجاوز 50 حرفاً.',
        ];
    }
}
