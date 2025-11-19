<?php
require 'includes/db.php';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];  // texto plano

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);
    $user = $stmt->fetch();

    if ($user) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['rol'] = $user['rol'];

        $ruta = $user['rol'] == 'admin' ? 'admin/' : ($user['rol'] == 'cajero' ? 'cajero/' : 'cliente/');
        header("Location: $ruta" . 'index.php');
        exit();
    } else {
        $mensaje = '<div class="alert alert-danger">Credenciales incorrectas</div>';
    }
}
?>
<!-- El mismo formulario de siempre -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Colas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Sistema de Colas Bancarias</h3>
                    <?= $mensaje ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100">Ingresar</button>
                    </form>
                    <hr>
                    <small class="text-muted">
                        admin@banco.com → admin1234<br>
                        cajero@banco.com → cajero1234<br>
                        cliente@banco.com → cliente1234
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>