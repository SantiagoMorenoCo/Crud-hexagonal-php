<?php

declare(strict_types=1);

final class UpdateUserCommand
{
    public string $id;
    public string $name;
    public string $email;
    public string $password;
    public string $role;
    public string $status;

    public function __construct(
        string $id,
        string $name,
        string $email,
        string $password,
        string $role,
        string $status
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->status = $status;
    }
}