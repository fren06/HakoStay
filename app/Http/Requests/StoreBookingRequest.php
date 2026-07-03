<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guest_name'     => ['required', 'string', 'max:100'],
            'guest_email'    => ['required', 'email', 'max:100'],
            'guest_phone'    => ['required', 'string', 'max:20'],
            'check_in_date'  => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'room_id'        => ['required', 'exists:rooms,id'],
            'booking_source' => ['nullable', 'string', 'max:50'],
            'total_amount'   => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'check_in_date.after_or_equal' => 'Check-in date cannot be in the past.',
            'check_out_date.after'         => 'Check-out date must be after check-in date.',
            'room_id.exists'               => 'The selected room is no longer available.',
        ];
    }
}
