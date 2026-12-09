<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Productos - clase mysqli</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Error</legend>

                <!-- Detalles de la excepción -->
                <table class="table">
                    <tbody>
                        <tr>
                            <th scope="row">Mensaje</th>
                            <td><?= $e->getMessage() ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Código</th>
                            <td><?= $e->getCode() ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Fichero</th>
                            <td><?= $e->getFile() ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Línea</th>
                            <td><?= $e->getLine() ?></td>
                        </tr>
                    </tbody>
                </table>

                <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
