<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shelter_id' => ['required', 'exists:shelters,id'],
            'name' => ['required', 'string', 'max:255'],
            'species' => ['required', 'in:Dog,Cat'],
            'breed' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0', 'max:100'],
            'gender' => ['required', 'in:Male,Female,Unknown'],
            'description' => ['nullable', 'string'],
            'status' => [Rule::requiredIf(fn () => $this->user()->is_admin), 'nullable', 'in:Available,Pending,Adopted'],
        ];
    }
}
