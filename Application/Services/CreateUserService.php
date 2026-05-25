<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/Out/SaveUserPort.php';
require_once __DIR__ . '/../Ports/Out/GetUserByEmailPort.php';

require_once __DIR__ . '/Dto/Commands/CreateUserCommand.php';

require_once __DIR__ . '/../../Domain/Models/UserModel.php';

require_once __DIR__ . '/../../Domain/ValueObjects/UserId.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserName.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserEmail.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserPassword.php';

require_once __DIR__ . '/../../Domain/Exceptions/UserAlreadyExistsException.php';

final class CreateUserService
{
    private SaveUserPort $saveUserPort;
    private GetUserByEmailPort $getUserByEmailPort;

    public function __construct(
        SaveUserPort $saveUserPort,
        GetUserByEmailPort $getUserByEmailPort
    ) {
        $this->saveUserPort = $saveUserPort;
        $this->getUserByEmailPort = $getUserByEmailPort;
    }

    public function execute(CreateUserCommand $command): UserModel
    {
        $email = new UserEmail($command->email);

        $existingUser = $this->getUserByEmailPort->getByEmail($email);

        if ($existingUser !== null) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists(
                $command->email
            );
        }

        $user = new UserModel(
            new UserId($command->id),
            new UserName($command->name),
            new UserEmail($command->email),
            new UserPassword($command->password),
            $command->role,
            $command->status
        );

        return $this->saveUserPort->save($user);
    }
}