<?php

declare(strict_types=1);

require_once __DIR__ . '/../Exceptions/InvalidUserPasswordException.php';

final class UserPassword
{
    private string $value;

    public function __construct(string $value)
    {
        if (strlen($value) < 6) {
            throw InvalidUserPasswordException::tooShort();
        }

        $this->value = password_hash($value, PASSWORD_BCRYPT);
    }

    public function value(): string
    {
        return $this->value;
    }

    public static function fromHash(string $hash): self
    {
        $instance = new self('123456');
        $instance->value = $hash;

        return $instance;
    }
}