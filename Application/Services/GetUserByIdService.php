<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/Out/GetUserByIdPort.php';

require_once __DIR__ . '/Dto/Queries/GetUserByIdQuery.php';

require_once __DIR__ . '/../../Domain/ValueObjects/UserId.php';

final class GetUserByIdService
{
    private GetUserByIdPort $getUserByIdPort;

    public function __construct(GetUserByIdPort $getUserByIdPort)
    {
        $this->getUserByIdPort = $getUserByIdPort;
    }

    public function execute(GetUserByIdQuery $query)
    {
        return $this->getUserByIdPort->getById(
            new UserId($query->id)
        );
    }
}