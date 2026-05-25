<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/Out/DeleteUserPort.php';

require_once __DIR__ . '/Dto/Commands/DeleteUserCommand.php';

require_once __DIR__ . '/../../Domain/ValueObjects/UserId.php';

final class DeleteUserService
{
    private DeleteUserPort $deleteUserPort;

    public function __construct(DeleteUserPort $deleteUserPort)
    {
        $this->deleteUserPort = $deleteUserPort;
    }

    public function execute(DeleteUserCommand $command): void
    {
        $this->deleteUserPort->delete(
            new UserId($command->id)
        );
    }
}