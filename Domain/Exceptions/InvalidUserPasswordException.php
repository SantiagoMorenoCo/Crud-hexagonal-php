<?php

declare(strict_types=1);

final class InvalidUserPasswordException extends Exception
{
    public static function tooShort(): self
    {
        return new self("La contraseña debe tener mínimo 6 caracteres.");
    }
}