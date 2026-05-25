<?php
declare(strict_types=1);

final class InvalidUserEmailException extends Exception
{
    public static function invalidFormat(string $email): self
    {
        return new self("El correo '{$email}' no es válido.");
    }
}