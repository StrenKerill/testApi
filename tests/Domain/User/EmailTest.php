<?php

namespace TestApi\Tests\Domain\User;

use PHPUnit\Framework\TestCase;
use TestApi\Domain\User\Email;

class EmailTest extends TestCase
{
    public function testValidEmailCreatesObject(): void
    {
        $email = new Email('test@example.com');
        $this->assertInstanceOf(Email::class, $email);
        $this->assertEquals('test@example.com', $email->value);
    }

    public function testInvalidEmailThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid email format');
        new Email('not-an-email');
    }

    public function testToStringReturnsEmail(): void
    {
        $email = new Email('user@domain.com');
        $this->assertEquals('user@domain.com', (string)$email);
    }
}