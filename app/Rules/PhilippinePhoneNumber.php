<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhilippinePhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^(09\d{9}|\+639\d{9}|639\d{9})$/', $value)) {
            $fail('The :attribute must be a valid Philippine mobile number.');
        }
    }
}