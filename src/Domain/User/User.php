<?php

namespace TestApi\Domain\User;

class User
{
    public private(set) string $lastName;
    public private(set) string $firstName;
    public private(set) string $middleName;
    public private(set) Email $email;
    public private(set) string $phone;
    public private(set) string $address;
    public private(set) Password $password;
    public private(set) string $referralCode;

    public function __construct(
        string $lastName,
        string $firstName,
        string $middleName,
        Email $email,
        string $phone,
        string $address,
        Password $password,
        string $referralCode
    ) {
        $this->lastName = $lastName;
        $this->firstName = $firstName;
        $this->middleName = $middleName;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->password = $password;
        $this->referralCode = $referralCode;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->firstName,
            'patronymic' => $this->middleName,
            'surname' => $this->lastName,
            'phone' => $this->phone,
            'email' => (string)$this->email,
            'address' => $this->address,
            'refovod_code' => $this->referralCode,
            'password' => (string)$this->password
        ];
    }
} 