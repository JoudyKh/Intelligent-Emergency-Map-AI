<?php

namespace App\Services\V1\Ai;

use App\DTOs\AiResponseDto;

class MockService
{
    public function askMessage(array $payload)
    {
        $dto = new AiResponseDto();

        return [
            'data' => $dto->jsonResponse()
        ];
    }
}
