<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_id'           => ['required', 'exists:rooms,id'],
            'issue_description' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'room_id.exists'               => 'The selected room does not exist.',
            'issue_description.required'   => 'Please describe the issue.',
        ];
    }
}
