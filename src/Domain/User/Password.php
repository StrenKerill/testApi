<?php

namespace TestApi\Domain\User;

final readonly class Password
{
    public private(set) string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    private function validate(string $value): void
    {
        if (strlen($value) < 6) {
            throw new \InvalidArgumentException('Password must be at least 6 characters long');
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}