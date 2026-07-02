<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[\+\d\s\-\(\)]+$/'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'service_type' => ['nullable', 'string', 'in:vehicle,tour,spa,general'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('validation.contact.name_required'),
            'message.required' => __('validation.contact.message_required'),
            'message.min' => __('validation.contact.message_min'),
            'phone.regex' => __('validation.contact.phone_invalid'),
        ];
    }
}
