<?php

namespace App\Rules;

use App\Enums\PhoneTypeEnum;
use App\Models\Phone;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniquePhoneRule implements ValidationRule
{
    public function __construct(
        protected ?int $ignoreUserId = null
    ) {
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = Phone::where('number', $value)
            ->where('type', PhoneTypeEnum::AUTH->value)
            ->whereNull('deleted_at')
            ->whereNotNull('verified_at');

        // Ignore all phones belonging to the current user if provided
        if ($this->ignoreUserId) {
            $query->where('user_id', '!=', $this->ignoreUserId);
        }

        if ($query->exists()) {
            $fail(__('validation.unique', ['attribute' => __('filament.users_management.citizen.phone')]));
        }
    }
}
