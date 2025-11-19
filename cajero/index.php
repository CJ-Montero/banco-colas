<?php
require '../includes/session.php';
require '../includes/db.php';
$mensaje = '';
if (isset($_POST['llamar'])) {
    $stmt = $pdo->query("SELECT * FROM turnos WHERE estado = 'espera' ORDER BY id ASC LIMIT 1");
    $turno = $stmt->fetch();
    if ($turno) {
        $stmt = $pdo->prepare("UPDATE turnos SET estado = 'llamado', cajero_id = ? WHERE id = ?");
        $stmt->execute([$_SESSION['user_id'], $turno['id']]);
        $mensaje = '<div class="alert alert-warning display-4 text-center">¡Llamando turno: <strong>' . $turno['numero'] . '</strong>!</div>
                    <audio autoplay><source src="https://www.soundjay.com/misc/sounds/bell-ringing-05.wav" type="audio/wav"></audio>';
    } else {
        $mensaje = '<div class="alert alert-info">No hay turnos en espera.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Cajero - Llamar Turno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-center">
    <div class="container mt-5">
        <h2>Cajero: <?php echo $_SESSION['nombre']; ?></h2>
        <a href="../logout.php" class="btn btn-outline-danger">Salir</a>
        <form method="POST" class="mt-4">
            <button type="submit" name="llamar" class="btn btn-danger btn-lg fs-4 px-5 py-3">LLAMAR SIGUIENTE TURNO</button>
        </form>
        <?php echo $mensaje; ?>
    </div>
</body>
</html>