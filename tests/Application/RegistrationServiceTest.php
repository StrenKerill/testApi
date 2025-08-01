<?php

namespace TestApi\Tests\Application;

use PHPUnit\Framework\TestCase;
use TestApi\Application\RegistrationService;
use TestApi\Domain\User\User;
use TestApi\Infrastructure\External\ApiClient;

class RegistrationServiceTest extends TestCase
{

    protected function setUp(): void
    {
        parent::setUp();
    }

    /**
     * @dataProvider validDataProvider
     */
    public function testServiceValidData(
        array $data,
        string $expectedMessage
    ): void {
        /** @var User&\PHPUnit\Framework\MockObject\MockObject $user */
        $user = $this->createMock(User::class);

        /** @var ApiClient&\PHPUnit\Framework\MockObject\MockObject $apiClient */
        $apiClient = $this->createMock(ApiClient::class);
        $apiClient->expects($this->once())
            ->method('registerUser')
            ->willReturn($data);

        $registrationService = new RegistrationService($apiClient);
        $result = $registrationService->execute($user);
        
        $this->assertEquals($expectedMessage, $result);
    }

    public static function validDataProvider(): \Generator
    {
        yield [
            [
                'status_code' => 201,
                'body' => [
                    'login_link' => 'good.com',
                ],
                'success' => true,
            ],
            'good.com',
        ];
        yield [
            [
                'status_code' => 400,
                'body' => [
                    'reason' => 'no',
                ],
                'success' => false,
            ],
            'no',
        ];
        yield [
            [
                'status_code' => 404,
                'body' => [
                    'reason' => 'nono',
                ],
                'success' => false,
            ],
            'nono',
        ];
        yield [
            [
                'status_code' => 409,
                'body' => [
                    'reason' => 'nonono',
                ],
                'success' => false,
            ],
            'nonono',
        ];
    }
} 