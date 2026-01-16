<?php

namespace App\DTOs;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageState;
use Illuminate\Support\Facades\Log;

class AiResponseDto
{
    public string|null $message;
    public string|null $emergencyType;
    public string|null $emergencySubtype;
    public float|null $severity;
    public string|null $missingInfo;
    public string|null $safetyTips;
    public array|null $report;
    public array|null $state;

    public function jsonResponse()
    {
        return [
            'message' => $this->message,
            'state' => [
                'emergency_type' => $this->emergencyType,
                'emergency_subtype' => $this->emergencySubtype,
                'severity' => $this->severity,
                'missing_info' => $this->missingInfo,
                'report' => $this->report
            ]
        ];
    }

    public function __construct(array|null $jsonResponse = null)
    {
        Log::info('AiResponseDto constructor input:', ['jsonResponse' => $jsonResponse]);
        if(!$jsonResponse){
            $messages = [
                'Hello, how can I help you today?',
                'Hi there! What seems to be the problem?',
                'Good day! I\'m here to assist you.',
                null
            ];
            $emergencyTypes = ['MEDICAL', 'FIRE', 'POLICE', 'TRAFFIC', 'NATURAL_DISASTER'];
            $emergencySubtypes = ['INJURY', 'ILLNESS', 'ACCIDENT', 'FIGHT', 'THEFT', 'FLOOD'];
            $missingInfoTypes = ['location details needed', 'contact info missing', 'time of incident unclear', null];
            $safetyTips = [
                'Stay calm and assess the situation',
                'Call emergency services immediately',
                'Move to a safe location if possible',
                'Do not approach dangerous situations'
            ];
            $reports = [
                [
                    'text' => 'Patient reports severe pain in left arm after fall',
                    'name' => 'report name',
                    'description' => 'report description',
                ],
                [
                    'text' => 'Suspicious activity in neighborhood',
                    'name' => 'report name',
                    'description' => 'report description',
                ],
                'description' => 'report description',
            ];
            $severities = [1.0, 3.5, 6.8, 9.2, 10.0];
            
            $jsonResponse = [
                'message' => $messages[array_rand($messages)],
                'state' => [
                    'emergency_type' => $emergencyTypes[array_rand($emergencyTypes)],
                    'emergency_subtype' => $emergencySubtypes[array_rand($emergencySubtypes)],
                    'severity' => $severities[array_rand($severities)],
                    'missing_info' => $missingInfoTypes[array_rand($missingInfoTypes)],
                    'report' => $reports[array_rand($reports)]
                ]
            ];
        }
        
        $this->message = $jsonResponse['message'] ?? null;
        $this->emergencyType = $jsonResponse['state']['emergency_type'] ?? null;
        $this->emergencySubtype = $jsonResponse['state']['emergency_subtype'] ?? null;
        $this->severity = $jsonResponse['state']['severity'] ?? null;
        $this->missingInfo = $jsonResponse['state']['missing_info'] ?? null;
        $this->report = $jsonResponse['state']['report'] ?? null;
        $this->state = $jsonResponse['state'] ?? null;
    }
}
