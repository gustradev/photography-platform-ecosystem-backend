<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;

class RespondToBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'action' => 'sometimes|required|in:accept,counter,reject',
            'price' => 'required_if:action,counter|numeric|min:0',
            'message' => 'nullable|string|max:1000',
        ];
    }
}