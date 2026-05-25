<?php

declare(strict_types=1);

final class UserAlreadyExistsException extends Exception
{
    public static function becauseEmailAlreadyExists(string $email): self
    {
        return new self("El correo '{$email}' ya existe.");
    }
}