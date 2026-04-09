<?php require_once 'config/db.php';
$stmt = $pdo->query("SELECT * FROM empleados ORDER BY id ASC LIMIT 10");
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>SGC - Empleados</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="sgc-layout">

        <?php include 'partials/sidebar.php'; ?>

        <main class="sgc-main">
            <h1 class="sgc-page-title">Colaboradores</h1>
            <p class="sgc-page-sub">Plantilla activa del sistema</p>

            <div class="sgc-card">
                <div class="sgc-card-body" style="padding:0">
                    <table class="sgc-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Fecha de Ingreso</th>
                                <th>Departamento</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($empleados as $emp): ?>
                                <tr>
                                    <td><?= $emp['id'] ?></td>
                                    <td><?= htmlspecialchars($emp['nombre']) ?></td>
                                    <td><?= htmlspecialchars($emp['apellido']) ?></td>
                                    <td><?= $emp['fecha_ingreso'] ?></td>
                                    <td><span class="sgc-badge"><?= htmlspecialchars($emp['departamento']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>

</html>