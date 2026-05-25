<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/Out/GetAllUsersPort.php';

final class GetAllUsersService
{
    private GetAllUsersPort $getAllUsersPort;

    public function __construct(GetAllUsersPort $getAllUsersPort)
    {
        $this->getAllUsersPort = $getAllUsersPort;
    }

    public function execute(): array
    {
        return $this->getAllUsersPort->getAll();
    }
}