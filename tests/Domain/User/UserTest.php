<?php

namespace TestApi\Tests\Domain\User;

use PHPUnit\Framework\TestCase;
use TestApi\Domain\User\User;
use TestApi\Domain\User\Email;
use TestApi\Domain\User\Password;

class UserTest extends TestCase
{
    public function testValidUserCreatesObject(): void
    {
        $user = new User(
            'Иванов',
            'Иван',
            'Иванович',
            new Email('ivanov@example.com'),
            '+7-999-123-45-67',
            'г. Москва, ул. Тверская, д. 1',
            new Password('password123'),
            'REF123456'
        );
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Иванов', $user->lastName);
        $this->assertEquals('Иван', $user->firstName);
        $this->assertEquals('Иванович', $user->middleName);
        $this->assertEquals('ivanov@example.com', (string)$user->email);
        $this->assertEquals('+7-999-123-45-67', $user->phone);
        $this->assertEquals('г. Москва, ул. Тверская, д. 1', $user->address);
        $this->assertEquals('password123', (string)$user->password);
        $this->assertEquals('REF123456', $user->referralCode);
    }

    /**
     * @dataProvider validUserDataProvider
     */
    public function testCreateUserWithValidData(
        string $lastName,
        string $firstName,
        string $middleName,
        string $email,
        string $phone,
        string $address,
        string $password,
        string $referralCode
    ): void {
        $user = new User(
            $lastName,
            $firstName,
            $middleName,
            new Email($email),
            $phone,
            $address,
            new Password($password),
            $referralCode
        );
        $this->assertEquals($lastName, $user->lastName);
        $this->assertEquals($firstName, $user->firstName);
        $this->assertEquals($middleName, $user->middleName);
        $this->assertEquals($email, (string)$user->email);
        $this->assertEquals($phone, $user->phone);
        $this->assertEquals($address, $user->address);
        $this->assertEquals($password, (string)$user->password);
        $this->assertEquals($referralCode, $user->referralCode);
    }

    public static function validUserDataProvider(): \Generator
    {
        yield 'Русские данные' => [
            'Иванов',
            'Иван',
            'Иванович',
            'ivanov@example.com',
            '+7-999-123-45-67',
            'г. Москва, ул. Тверская, д. 1',
            'password123',
            'REF123456'
        ];
        yield 'Английские данные' => [
            'Smith',
            'John',
            'Michael',
            'john.smith@example.com',
            '+1-555-123-4567',
            '123 Main St, New York, NY 10001',
            'strongpassword',
            'REF789012'
        ];
        yield 'Специальные символы в адресе' => [
            'Петров',
            'Петр',
            'Петрович',
            'petrov@example.com',
            '+7-999-987-65-43',
            'г. Санкт-Петербург, Невский пр., д. 28, кв. 15',
            'mypassword123',
            'REF345678'
        ];
    }

    public function testToArrayMethod(): void
    {
        $user = new User(
            'Иванов',
            'Иван',
            'Иванович',
            new Email('test@example.com'),
            '+7-999-123-45-67',
            'Москва',
            new Password('password123'),
            'REF999888'
        );
        $expectedArray = [
            'name' => 'Иван',
            'patronymic' => 'Иванович',
            'surname' => 'Иванов',
            'phone' => '+7-999-123-45-67',
            'email' => 'test@example.com',
            'address' => 'Москва',
            'refovod_code' => 'REF999888',
            'password' => 'password123'
        ];
        $this->assertEquals($expectedArray, $user->toArray());
    }
} 