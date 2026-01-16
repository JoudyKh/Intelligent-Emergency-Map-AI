<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PhoneNumberRule implements ValidationRule
{
    public function __construct(
        protected int $min = 8,
        protected int $max = 15
    ) {
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Validate it's a string
        if (!is_string($value)) {
            $fail(trans('validation.string', ['attribute' => $attribute]));
            return;
        }

        if (Str::length($value) < $this->min) {
            $fail(trans('validation.min.string', [
                'attribute' => $attribute,
                'min' => $this->min
            ]));
            return;
        }

        if (Str::length($value) > $this->max) {
            $fail(trans('validation.max.string', [
                'attribute' => $attribute,
                'max' => $this->max
            ]));
            return;
        }
    }
}
