<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * رقم هاتف ليبيا: 10 أرقام فقط تبدأ بـ 09 (مثل 0912345678).
 */
class LibyanPhone implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = trim((string) $value);
        if ($value === '') {
            return; // للقيم الفارغة (مع nullable) لا نطبق التحقق
        }
        $digits = preg_replace('/\D/', '', $value);
        if (strlen($digits) !== 10 || ! preg_match('/^09[0-9]{8}$/', $digits)) {
            $fail('رقم الهاتف يجب أن يكون 10 أرقام ليبية تبدأ بـ 09 (مثل 0912345678).');
        }
    }
}
