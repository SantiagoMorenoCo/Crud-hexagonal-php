<?php

declare(strict_types=1);

final class InvalidUserNameException extends Exception
{
    public static function emptyName(): self
    {
        return new self("El nombre no puede estar vacío.");
    }
}