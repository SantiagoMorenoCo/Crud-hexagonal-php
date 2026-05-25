<?php

declare(strict_types=1);

final class UserNotFoundException extends Exception
{
    public static function becauseUserDoesNotExist(): self
    {
        return new self("Usuario no encontrado.");
    }
}