<?php

namespace App\Http\Requests\V1\Ai;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class AskAiMockRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        Log::info('AskAiMockRequest authorize');
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        ];
    }
}
