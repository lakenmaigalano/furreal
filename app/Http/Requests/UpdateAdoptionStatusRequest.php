<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdoptionStatusRequest extends FormRequest
{
   public function authorize(): bool { return true; } // admin middleware already protects the route

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:Approved,Rejected'],
        ];
    }
}
