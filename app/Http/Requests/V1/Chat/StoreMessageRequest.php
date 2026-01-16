<?php

namespace App\Http\Requests\V1\Chat;

use App\Enums\RoleEnum;
use App\Models\Conversation;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMessageRequest extends FormRequest
{
    public User $user;

    public function prepareForValidation()
    {
        $this->user = $this->user('sanctum');

        if($this->route('conversationIdOrNew') != Conversation::CREATE_KEY_NEW){
            $this->merge([
                'conversation_id' => $this->route('conversationIdOrNew'),
            ]);
        }
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if($this->route('conversationIdOrNew') == Conversation::CREATE_KEY_NEW){
            return $this->user->hasRole(RoleEnum::CITIZEN->value);
        }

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
            'location' => ['required', 'array'],
            'location.lat' => ['required', 'numeric', 'between:-90,90'],
            'location.lon' => ['required', 'numeric', 'between:-180,180'],
            'location.address' => ['required', 'string', 'max:255'],
            'conversation_id' => [
                Rule::requiredIf($this->route('conversationIdOrNew') != Conversation::CREATE_KEY_NEW),
                'integer',
                 function($attribute,$value,$fail){
                    $conversation = Conversation::with(['topic'])
                    ->where([
                        'id' => $value,
                        'topic_type' => Report::class,
                    ])
                    ->first();

                    if(!$conversation){
                        $fail('The selected conversation is invalid.');
                        return ;
                    }

                    // Check if user is the initiator, coordinator, or responder
                    $report = $conversation->topic;
                    // Allow if user is the initiator
                    if($report->initiator_id == $this->user->id){
                        return;
                    }

                    // foreach($this->user->roles as $role);
                    // $userRole = RoleEnum::from($this->user->role);


                    // Allow coordinators and responders to participate
                    // if(in_array($userRole, [RoleEnum::COORDINATOR, RoleEnum::RESPONDER])){
                    //     // Check if they have access to this report based on their role
                    //     if($userRole === RoleEnum::COORDINATOR){
                    //         // Coordinators can access all reports
                    //         return;
                    //     } elseif($userRole === RoleEnum::RESPONDER){
                    //         // Responders can only access assigned reports
                    //         $latestStatus = $report->latestStatus;
                    //         if($latestStatus && in_array($latestStatus->status->value, ['assigned', 'in_resolve'])){
                    //             return;
                    //         }
                    //     }
                    // }

                    // $fail('You are not authorized to access this conversation.');
                }
            ],
            'text' => [Rule::requiredIf($this->missing('voice_record')), 'string', 'min:1', 'max:4000'],
            'voice_record' => [Rule::requiredIf($this->missing('text')), 'file', 'mimes:mp3,wav,ogg,m4a,webm', 'max:10240'], // 10MB max
        ];
    }

    /**
     * Custom validation rules
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Either text or voice_record must be provided
            if (empty($this->text) && !$this->hasFile('voice_record')) {
                $validator->errors()->add('message', 'Either text message or voice record must be provided.');
            }
        });
    }
}
