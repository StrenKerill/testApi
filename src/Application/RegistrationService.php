<?php

namespace TestApi\Application;

use TestApi\Domain\User\User;
use TestApi\Infrastructure\External\ApiClient;

class RegistrationService
{
    private ApiClient $apiClient;

    public function __construct(
        ApiClient $apiClient
    ) {
        $this->apiClient = $apiClient;
    }

    public function execute(User $user): string
    {
        $apiResult = $this->apiClient->registerUser($user);

        $result = $this->returnMessageFromApiResult($apiResult);
        
        return $result;
    }

    private function returnMessageFromApiResult(array $apiResult): string
    {
        return match($apiResult['status_code']) {
            201 => $apiResult['body']['login_link'],
            400, 404, 409 => $apiResult['body']['reason'],
            default => 'Произошла ошибка при регистрации.',
        };
    }
} 