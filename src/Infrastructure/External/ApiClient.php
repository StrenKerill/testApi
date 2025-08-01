<?php

namespace TestApi\Infrastructure\External;

use TestApi\Domain\User\User;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class ApiClient
{
    private Client $httpClient;
    private string $baseUrl;
    private string $username;
    private string $password;

    public function __construct(
        string $baseUrl = 'https://go.dev-01.ru',
        string $username = 'realuser',
        string $password = 'truestrongpassword'
    ) {
        $this->baseUrl = $baseUrl;
        $this->username = $username;
        $this->password = $password;
        $this->httpClient = new Client([
            'timeout' => 30,
        ]);
    }

    public function registerUser(User $user): array
    {
        try {
            $response = $this->httpClient->post($this->baseUrl . '/api/v1/account/register', [
                'auth' => [$this->username, $this->password],
                'json' => $user->toArray(),
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ]
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = json_decode($response->getBody()->getContents(), true);

            return [
                'status_code' => $statusCode,
                'body' => $responseBody,
                'success' => $statusCode === 200 || $statusCode === 201
            ];
        } catch (RequestException $e) {
            $response = $e->getResponse();
            $statusCode = $response ? $response->getStatusCode() : 0;
            $responseBody = $response ? json_decode($response->getBody()->getContents(), true) : null;

            return [
                'status_code' => $statusCode,
                'body' => $responseBody,
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
} 