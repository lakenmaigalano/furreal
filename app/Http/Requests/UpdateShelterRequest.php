<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShelterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $shelter = $this->route('shelter');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('shelters', 'name')->ignore($shelter),
            ],
            'address' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:30'],
        ];
    }
}