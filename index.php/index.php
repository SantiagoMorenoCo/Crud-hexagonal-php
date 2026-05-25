<?php

declare(strict_types=1);

require_once __DIR__ . '/Infrastructure/Adapters/Persistence/MySQL/Config/Connection.php';

require_once __DIR__ . '/Infrastructure/Adapters/Persistence/MySQL/Mapper/UserPersistenceMapper.php';

require_once __DIR__ . '/Infrastructure/Adapters/Persistence/MySQL/Repository/UserRepositoryMySQL.php';

require_once __DIR__ . '/Application/Services/CreateUserService.php';
require_once __DIR__ . '/Application/Services/GetAllUsersService.php';

require_once __DIR__ . '/Application/Services/Dto/Commands/CreateUserCommand.php';

try {

    $connection = new Connection(
        'localhost',
        3306,
        'crud_hexagonal',
        'root',
        ''
    );

    $pdo = $connection->createPdo();

    $mapper = new UserPersistenceMapper();

    $repository = new UserRepositoryMySQL(
        $pdo,
        $mapper
    );

    $createUserService = new CreateUserService(
        $repository,
        $repository
    );

    $getAllUsersService = new GetAllUsersService(
        $repository
    );

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $command = new CreateUserCommand(
            uniqid(),
            $_POST['name'],
            $_POST['email'],
            $_POST['password'],
            $_POST['role'],
            $_POST['status']
        );

        $createUserService->execute($command);

        header('Location: index.php');
        exit;
    }

    $users = $getAllUsersService->execute();

} catch (Throwable $exception) {

    die($exception->getMessage());
}
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Hexagonal PHP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h1 class="mb-4">
            CRUD PHP Arquitectura Hexagonal
        </h1>

        <form method="POST">

            <div class="mb-3">
                <label>Nombre</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Correo</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Contraseña</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Rol</label>

                <input
                    type="text"
                    name="role"
                    class="form-control"
                    value="USER"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Estado</label>

                <select
                    name="status"
                    class="form-control"
                >
                    <option value="ACTIVE">
                        ACTIVO
                    </option>

                    <option value="INACTIVE">
                        INACTIVO
                    </option>
                </select>
            </div>

            <button class="btn btn-primary">
                Guardar Usuario
            </button>

        </form>

    </div>

    <div class="card shadow p-4 mt-4">

        <h2>Usuarios Registrados</h2>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($users as $user): ?>

                <tr>

                    <td>
                        <?= $user->id()->value(); ?>
                    </td>

                    <td>
                        <?= $user->name()->value(); ?>
                    </td>

                    <td>
                        <?= $user->email()->value(); ?>
                    </td>

                    <td>
                        <?= $user->role(); ?>
                    </td>

                    <td>
                        <?= $user->status(); ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>