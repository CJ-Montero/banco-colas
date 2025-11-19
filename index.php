<?php
require '../includes/session.php';
require '../includes/db.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $servicio_id = (int)$_POST['servicio_id'];

    // Obtener prefijo del servicio
    $stmt = $pdo->prepare("SELECT prefijo FROM servicios WHERE id = ?");
    $stmt->execute([$servicio_id]);
    $prefijo = $stmt->fetchColumn();

    // Generar número de turno (A-251117001, B-251117002, etc.)
    $hoy = date('dmy');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM turnos WHERE numero LIKE ?");
    $stmt->execute(["$prefijo-$hoy%"]);
    $secuencia = str_pad($stmt->fetchColumn() + 1, 3, '0', STR_PAD_LEFT);
    $numero_turno = "$prefijo-$hoy$secuencia";

    // Insertar turno
    $stmt = $pdo->prepare("INSERT INTO turnos (numero, servicio_id, estado) VALUES (?, ?, 'espera')");
    if ($stmt->execute([$numero_turno, $servicio_id])) {
        $mensaje = "<div class='alert alert-success text-center fs-1'>¡TU TURNO ES: <strong>$numero_turno</strong>!</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Error al generar turno.</div>";
    }
}

// Listar servicios
$servicios = $pdo->query("SELECT * FROM servicios")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cliente - Sacar Turno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row">
        <div class="col-12 text-center">
            <h1>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?> (Cliente)</h1>
            <a href="../logout.php" class="btn btn-danger mb-4">Cerrar Sesión</a>
            <hr>
            <?= $mensaje ?>
            <div class="card mx-auto" style="max-width: 500px;">
                <div class="card-body">
                    <h3 class="text-center">Sacar Turno</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fs-4">Selecciona tu servicio:</label>
                            <select name="servicio_id" class="form-select form-select-lg" required>
                                <?php foreach ($servicios as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['nombre'] ?> (<?= $s['prefijo'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100 fs-3">GENERAR TURNO</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
