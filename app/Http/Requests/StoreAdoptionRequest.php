<?php

namespace App\Http\Requests;

use App\Rules\PhilippinePhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class StoreAdoptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', new PhilippinePhoneNumber],
            'address' => ['required', 'string', 'max:255'],
        ];
    }
}