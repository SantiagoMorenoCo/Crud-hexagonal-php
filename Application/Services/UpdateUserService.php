<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/Out/UpdateUserPort.php';

require_once __DIR__ . '/Dto/Commands/UpdateUserCommand.php';

require_once __DIR__ . '/../../Domain/Models/UserModel.php';

require_once __DIR__ . '/../../Domain/ValueObjects/UserId.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserName.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserEmail.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserPassword.php';

final class UpdateUserService
{
    private UpdateUserPort $updateUserPort;

    public function __construct(UpdateUserPort $updateUserPort)
    {
        $this->updateUserPort = $updateUserPort;
    }

    public function execute(UpdateUserCommand $command): UserModel
    {
        $user = new UserModel(
            new UserId($command->id),
            new UserName($command->name),
            new UserEmail($command->email),
            new UserPassword($command->password),
            $command->role,
            $command->status
        );

        return $this->updateUserPort->update($user);
    }
}