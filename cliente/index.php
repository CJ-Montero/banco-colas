<?php
require '../includes/session.php';
require '../includes/db.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servicio_id = (int)$_POST['servicio_id'];

    $stmt = $pdo->prepare("SELECT prefijo FROM servicios WHERE id = ?");
    $stmt->execute([$servicio_id]);
    $prefijo = $stmt->fetchColumn();

    if (!$prefijo) {
        $mensaje = '<div class="alert alert-danger">Servicio no encontrado.</div>';
    } else {
        $hoy = date('dmy'); // ej: 171125
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM turnos WHERE numero LIKE ?");
        $stmt->execute(["$prefijo-$hoy%"]);
        $seq = str_pad($stmt->fetchColumn() + 1, 3, '0', STR_PAD_LEFT);
        $numero_turno = "$prefijo-$hoy$seq"; // ej: A-171125001

        $stmt = $pdo->prepare("INSERT INTO turnos (numero, servicio_id, estado) VALUES (?, ?, 'espera')");
        if ($stmt->execute([$numero_turno, $servicio_id])) {
            $mensaje = "<div class='alert alert-success text-center p-5 bg-light rounded'>
                            <h1 class='display-1 fw-bold text-success'>$numero_turno</h1>
                            <h3>¡Tu turno ha sido generado con éxito!</h3>
                        </div>";
        } else {
            $mensaje = '<div class="alert alert-danger">Error al generar turno.</div>';
        }
    }
}

$servicios = $pdo->query("SELECT * FROM servicios ORDER BY nombre")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cliente - Sacar Turno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="text-center mb-4">
        <h1>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?> (Cliente)</h1>
        <a href="../logout.php" class="btn btn-outline-danger">Cerrar Sesión</a>
    </div>

    <?= $mensaje ?>

    <div class="card mx-auto shadow" style="max-width: 600px;">
        <div class="card-header bg-primary text-white text-center">
            <h3>SACAR TURNO</h3>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label fs-5">Selecciona tu servicio:</label>
                    <select name="servicio_id" class="form-select form-select-lg" required>
                        <option value="">-- Elige uno --</option>
                        <?php foreach ($servicios as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= $s['nombre'] ?> (<?= $s['prefijo'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success btn-lg w-100">GENERAR TURNO</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>