<?php
require_once 'config/db.php';

$empleados = $pdo->query("SELECT id, nombre, apellido FROM empleados ORDER BY nombre ASC")
                 ->fetchAll(PDO::FETCH_ASSOC);

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id_empleado'];

    $stmt = $pdo->prepare("
        SELECT e.nombre, e.apellido, e.departamento,
               SUM(s.salario_reportado) AS total_salarios
        FROM empleados e
        JOIN salarios s ON e.id = s.id_empleado
        WHERE s.anio = YEAR(CURDATE()) AND e.id = ?
        GROUP BY e.id
    ");
    $stmt->execute([$id]);
    $empleado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($empleado) {
        $resultado = [
            'nombre'         => $empleado['nombre'] . ' ' . $empleado['apellido'],
            'departamento'   => $empleado['departamento'],
            'total_salarios' => $empleado['total_salarios'],
            'aguinaldo'      => $empleado['total_salarios'] / 12
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SGC - Aguinaldo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="sgc-layout">

    <?php include 'partials/sidebar.php'; ?>

    <main class="sgc-main">
        <h1 class="sgc-page-title">Cálculo de Aguinaldo</h1>
        <p class="sgc-page-sub">Consultá el aguinaldo según salarios devengados en <?= date('Y') ?></p>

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
                    <button type="submit" class="sgc-btn sgc-btn-success sgc-btn-block">
                        Calcular Aguinaldo
                    </button>
                </form>
            </div>
        </div>

        <?php if ($resultado): ?>
        <div class="sgc-result" style="max-width: 520px;">
            <p class="sgc-result-title">✓ Resultado</p>
            <div class="sgc-result-row">
                <span class="sgc-result-label">Empleado</span>
                <span class="sgc-result-value"><?= htmlspecialchars($resultado['nombre']) ?></span>
            </div>
            <div class="sgc-result-row">
                <span class="sgc-result-label">Departamento</span>
                <span class="sgc-result-value"><?= htmlspecialchars($resultado['departamento']) ?></span>
            </div>
            <div class="sgc-result-row">
                <span class="sgc-result-label">Total salarios <?= date('Y') ?></span>
                <span class="sgc-result-value">₡<?= number_format($resultado['total_salarios'], 2) ?></span>
            </div>
            <div class="sgc-result-row">
                <span class="sgc-result-label">Aguinaldo</span>
                <span class="sgc-result-value highlight">₡<?= number_format($resultado['aguinaldo'], 2) ?></span>
            </div>
        </div>
        <?php endif; ?>

    </main>
</div>
</body>
</html>