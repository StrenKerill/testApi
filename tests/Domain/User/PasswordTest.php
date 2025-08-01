<?php

namespace TestApi\Tests\Domain\User;

use PHPUnit\Framework\TestCase;
use TestApi\Domain\User\Password;

class PasswordTest extends TestCase
{
    public function testValidPasswordCreatesObject(): void
    {
        $password = new Password('secret123');
        $this->assertInstanceOf(Password::class, $password);
        $this->assertEquals('secret123', $password->value);
    }

    public function testShortPasswordThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Password must be at least 6 characters long');
        new Password('123');
    }

    public function testToStringReturnsPassword(): void
    {
        $password = new Password('mypassword');
        $this->assertEquals('mypassword', (string)$password);
    }
}