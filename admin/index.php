<?php
require '../includes/session.php';
require '../includes/db.php';
if ($_SESSION['rol'] != 'admin') header("Location: ../login.php");

// Crear turno (ejemplo CRUD)
if (isset($_POST['crear'])) {
    // Validaciones...
    $numero = $_POST['numero'];
    $servicio_id = (int)$_POST['servicio_id'];
    $pdo->prepare("INSERT INTO turnos (numero, servicio_id) VALUES (?, ?)")->execute([$numero, $servicio_id]);
    $exito = '<div class="alert alert-success">Turno creado.</div>';
}

// Leer turnos
$turnos = $pdo->query("SELECT t.*, s.nombre as servicio FROM turnos t JOIN servicios s ON t.servicio_id = s.id")->fetchAll();

// Eliminar (solo admin)
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $pdo->prepare("DELETE FROM turnos WHERE id = ?")->execute([$id]);
    header("Location: index.php");
}
$servicios = $pdo->query("SELECT * FROM servicios")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Admin - Gestión Turnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Admin: <?php echo $_SESSION['nombre']; ?></h2>
        <a href="../logout.php" class="btn btn-outline-danger">Salir</a>
        <?php echo $exito ?? ''; ?>
        <!-- Crear -->
        <div class="card mt-3">
            <div class="card-body">
                <h4>Crear Turno</h4>
                <form method="POST">
                    <div class="mb-3">
                        <input type="text" name="numero" class="form-control" placeholder="Número (ej: A-001)" required>
                    </div>
                    <div class="mb-3">
                        <select name="servicio_id" class="form-select" required>
                            <?php foreach ($servicios as $s): ?>
                                <option value="<?php echo $s['id']; ?>"><?php echo $s['nombre']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="crear" class="btn btn-primary">Crear</button>
                </form>
            </div>
        </div>
        <!-- Leer/Eliminar -->
        <div class="card mt-4">
            <div class="card-body">
                <h4>Lista de Turnos</h4>
                <table class="table">
                    <thead><tr><th>ID</th><th>Número</th><th>Servicio</th><th>Estado</th><th>Acciones</th></tr></thead>
                    <tbody>
                        <?php foreach ($turnos as $t): ?>
                            <tr>
                                <td><?php echo $t['id']; ?></td>
                                <td><?php echo $t['numero']; ?></td>
                                <td><?php echo $t['servicio']; ?></td>
                                <td><?php echo $t['estado']; ?></td>
                                <td><a href="?eliminar=<?php echo $t['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>