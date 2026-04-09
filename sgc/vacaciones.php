<?php
require_once 'config/db.php';

$empleados = $pdo->query("SELECT id, nombre, apellido, fecha_ingreso FROM empleados ORDER BY nombre ASC")
                 ->fetchAll(PDO::FETCH_ASSOC);

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id_empleado'];

    $stmt = $pdo->prepare("SELECT nombre, apellido, fecha_ingreso FROM empleados WHERE id = ?");
    $stmt->execute([$id]);
    $empleado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($empleado) {
        $inicio = new DateTime($empleado['fecha_ingreso']);
        $hoy    = new DateTime();
        $diff   = $inicio->diff($hoy);
        $meses  = ($diff->y * 12) + $diff->m;

        $resultado = [
            'nombre'  => $empleado['nombre'] . ' ' . $empleado['apellido'],
            'ingreso' => $empleado['fecha_ingreso'],
            'meses'   => $meses,
            'dias'    => $meses
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SGC - Vacaciones</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="sgc-layout">

    <?php include 'partials/sidebar.php'; ?>

    <main class="sgc-main">
        <h1 class="sgc-page-title">Gestión de Vacaciones</h1>
        <p class="sgc-page-sub">Calculá los días disponibles según antigüedad del colaborador</p>

        <div class="sgc-card" style="max-width: 520px;">
            <div class="sgc-card-body">
                <form method="POST">
                    <div style="margin-bottom: 20px;">
                        <label class="sgc-label">Empleado</label>
                        <select name="id_empleado" class="sgc-select" required>
                            <option value="">-- Seleccioná un empleado --</option>
                            <?php foreach ($empleados as $emp): ?>
                            <option value="<?= $emp['id'] ?>"
                                <?= (isset($_POST['id_empleado']) && $_POST['id_empleado'] == $emp['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="sgc-btn sgc-btn-primary sgc-btn-block">
                        Solicitar Vacaciones
                    </button>
                </form>
            </div>
        </div>

        <?php if ($resultado): ?>
        <div class="sgc-result" style="max-width: 520px;">
            <p class="sgc-result-title">✓ Solicitud Aprobada</p>
            <div class="sgc-result-row">
                <span class="sgc-result-label">Empleado</span>
                <span class="sgc-result-value"><?= htmlspecialchars($resultado['nombre']) ?></span>
            </div>
            <div class="sgc-result-row">
                <span class="sgc-result-label">Fecha de ingreso</span>
                <span class="sgc-result-value"><?= $resultado['ingreso'] ?></span>
            </div>
            <div class="sgc-result-row">
                <span class="sgc-result-label">Meses trabajados</span>
                <span class="sgc-result-value"><?= $resultado['meses'] ?> meses</span>
            </div>
            <div class="sgc-result-row">
                <span class="sgc-result-label">Días aprobados</span>
                <span class="sgc-result-value highlight"><?= $resultado['dias'] ?> días</span>
            </div>
        </div>
        <?php endif; ?>

    </main>
</div>
</body>
</html>