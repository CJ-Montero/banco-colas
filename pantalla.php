<?php require 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Pantalla Turnos</title>
    <meta http-equiv="refresh" content="5">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #000; color: #00ff00; font-size: 5rem; text-align: center; padding-top: 20vh; }</style>
</head>
<body>
    <?php
    $actual = $pdo->query("SELECT numero FROM turnos WHERE estado = 'llamado' ORDER BY id DESC LIMIT 1")->fetchColumn();
    echo $actual ? '<div class="display-1">TURNO ACTUAL: <strong>' . strtoupper($actual) . '</strong></div>' : '<div class="display-1">SIN TURNOS</div>';
    ?>
</body>
</html>