<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // public booking; guest checkout allowed
    }

    public function rules(): array
    {
        $guestRequired = $this->user() ? 'nullable' : 'required';

        return [
            'start_utc' => ['required', 'date'],
            'staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'guest_name' => [$guestRequired, 'string', 'max:120'],
            'guest_email' => [$guestRequired, 'email', 'max:180'],
            'guest_phone' => ['nullable', 'string', 'max:32'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['nullable', 'in:stripe,paypal,razorpay,manual'],
        ];
    }

    public function messages(): array
    {
        return [
            'guest_name.required' => 'Please tell us your name.',
            'guest_email.required' => 'We need an email to send your confirmation.',
        ];
    }
}
