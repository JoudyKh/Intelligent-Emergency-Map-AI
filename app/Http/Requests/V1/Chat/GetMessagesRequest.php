<?php

namespace App\Http\Requests\V1\Chat;

use App\Enums\RoleEnum;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class GetMessagesRequest extends FormRequest
{
    public User $user;
    public function prepareForValidation()
    {
        $this->user = $this->user('sanctum');
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {

        if($this->user->hasRole(RoleEnum::COORDINATOR->value)){
            return true;
        }
        $conversationId = $this->route('conversation');

        if(!(is_int($conversationId) || is_string($conversationId))){
            $conversationId = $conversationId->id ;
        }

        return Participant::where([
            'sender_id' => $this->user->id,
            'sender_type' => User::class,
            'conversation_id' => $conversationId,
        ])->exists();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
