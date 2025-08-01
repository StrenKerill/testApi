<?php

namespace TestApi\Tests\Integration;

use PHPUnit\Framework\TestCase;
use TestApi\Infrastructure\External\ApiClient;
use TestApi\Domain\User\User;
use PHPUnit\Framework\MockObject\MockObject;

class RegisterUserApiTest extends TestCase
{
    private ApiClient $apiClient;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->apiClient = new ApiClient();
    }

    /**
     * @dataProvider validDataProvider
     */
    public function testValidData(
        array $userDataToArray,
        int $expectedCode,
        ?string $expectedMessage
    ): void {
        $user = $this->createMock(User::class);
        $user->expects($this->once())
            ->method('toArray')
            ->willReturn($userDataToArray);

        /** @var User&\PHPUnit\Framework\MockObject\MockObject $user */
        $result = $this->apiClient->registerUser($user);
        
        if ($result['status_code'] === 201) {
            $this->assertTrue($result['success']);
            $this->assertEquals($expectedCode, $result['status_code']);
            $this->assertNotEmpty($result['body']['login_link']);
        } else {
            $this->assertFalse($result['success']);
            $this->assertEquals(409, $result['status_code']);
            $this->assertEquals($expectedMessage, $result['body']['reason']);
        }
    }

    public static function validDataProvider(): \Generator
    {
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7 921 751 20 21',
                'email' => 'testtasasddeggsttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testpassword123',
            ],
            201,
            null,
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7 921 751 20 21',
                'email' => 'testtesttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testpassword123',
            ],
            409,
            'Аккаунт с таким email уже зарегистрирован',
        ];
    }

    /**
     * @dataProvider invalidDataProvider
     */
    public function testInvalidData(
        array $userDataToArray,
        int $expectedCode,
        string $expectedMessage
    ): void {
        $user = $this->createMock(User::class);
        $user->expects($this->once())
            ->method('toArray')
            ->willReturn($userDataToArray);

        /** @var User&\PHPUnit\Framework\MockObject\MockObject $user */
        $result = $this->apiClient->registerUser($user);

        $this->assertFalse($result['success']);
        $this->assertEquals($expectedCode, $result['status_code']);
        $this->assertEquals($expectedMessage, $result['body']['reason']);
    }

    public static function invalidDataProvider(): \Generator
    {
        yield [
            [
                'name' => '',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7 921 751 20 21',
                'email' => 'testktesttesttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testpassword123',
            ],
            400,
            'name - Значение не должно быть пустым.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => '',
                'surname' => 'Тестов',
                'phone' => '+7 921 751 20 21',
                'email' => 'testjtesttesttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testpassword123',
            ],
            400,
            'patronymic - Значение не должно быть пустым.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => '',
                'phone' => '+7 921 751 20 21',
                'email' => 'testtehsttesttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testpassword123',
            ],
            400,
            'surname - Значение не должно быть пустым.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '',
                'email' => 'testtgesttesttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testpassword123',
            ],
            400,
            'phone - Значение не должно быть пустым.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7 921 751 20 21',
                'email' => '',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testpassword123',
            ],
            400,
            'email - Значение не должно быть пустым.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7 921 751 20 21',
                'email' => 'testtfesttesttest@mail.ru',
                'address' => '',
                'refovod_code' => 'REF111222',
                'password' => 'testpassword123',
            ],
            400,
            'address - Значение не должно быть пустым.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7 921 751 20 21',
                'email' => 'testdtesttesttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => '',
                'password' => 'testpassword123',
            ],
            400,
            'refovodCode - Значение не должно быть пустым.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7 921 751 20 21',
                'email' => 'teststsesttesttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => '',
            ],
            400,
            'password - Значение не должно быть пустым.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '1',
                'email' => 'testztesttesttest@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testtetset',
            ],
            409,
            'Невалидный номер телефона.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '999-123-45-67',
                'email' => 'texcst@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testtetset',
            ],
            409,
            'Невалидный номер телефона.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7-999-123-45',
                'email' => 'tevcst@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testtetset',
            ],
            409,
            'Невалидный номер телефона.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7-999-123-45-67a',
                'email' => 'tebvcst@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testtetset',
            ],
            409,
            'Невалидный номер телефона.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+1-555-123-4567',
                'email' => 'tnvbeghjjst@mail.ru',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testtetset',
            ],
            409,
            'Невалидный номер телефона.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7-999-000-00',
                'email' => 'testgfgdfd',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => 'testtetset',
            ],
            409,
            'Невалидная почта.',
        ];
        yield [
            [
                'name' => 'Тест',
                'patronymic' => 'Тестович',
                'surname' => 'Тестов',
                'phone' => '+7-999-000-00',
                'email' => 'tmbnasdest',
                'address' => 'г. Москва, ул. Тестовая, д. 1',
                'refovod_code' => 'REF111222',
                'password' => '1',
            ],
            409,
            'Невалидный пароль.',
        ];
    }
} 