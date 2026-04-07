<?php
session_start();
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header('Location: index.php');
    exit;
}
$dataFile = __DIR__ . '/data.json';
$entries = [];
if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $entries = json_decode($json, true) ?? [];
}
$errors = [];
success: if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'entry') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $edad = trim($_POST['edad'] ?? '');
    $detalle = trim($_POST['detalle'] ?? '');
    if ($nombre === '') {
        $errors[] = 'El nombre es obligatorio.';
    }
    if ($email === '') {
        $errors[] = 'El correo electrónico es obligatorio.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'El correo electrónico no tiene un formato válido.';
    }
    if ($edad === '') {
        $errors[] = 'La edad es obligatoria.';
    } elseif (!ctype_digit($edad) || (int)$edad < 1 || (int)$edad > 120) {
        $errors[] = 'La edad debe ser un número entre 1 y 120.';
    }
    if ($detalle === '') {
        $errors[] = 'El detalle es obligatorio.';
    } elseif (strlen($detalle) > 200) {
        $errors[] = 'El detalle no debe superar los 200 caracteres.';
    }
    if (empty($errors)) {
        $newEntry = [
            'nombre' => $nombre,
            'email' => $email,
            'edad' => (int)$edad,
            'detalle' => $detalle,
            'fecha' => date('Y-m-d H:i:s')
        ];
        $entries[] = $newEntry;
        file_put_contents($dataFile, json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        header('Location: dashboard.php?success=1');
        exit;
    }
}
if (!empty($entries)) {
    usort($entries, function ($a, $b) {
        return strcmp($a['nombre'], $b['nombre']);
    });
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Control de Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <header class="top-bar">
            <div>
                <h1>Panel de control</h1>
                <p>Usuario autenticado: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
            </div>
            <a class="button button-secondary" href="logout.php">Cerrar sesión</a>
        </header>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Entrada guardada correctamente.</div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <section class="card">
            <h2>Agregar datos</h2>
            <form method="post" novalidate>
                <input type="hidden" name="form_type" value="entry">
                <label>
                    Nombre completo
                    <input type="text" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
                </label>
                <label>
                    Correo electrónico
                    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </label>
                <label>
                    Edad
                    <input type="number" name="edad" min="1" max="120" value="<?= htmlspecialchars($_POST['edad'] ?? '') ?>" required>
                </label>
                <label>
                    Detalle
                    <textarea name="detalle" rows="4" maxlength="200" required><?= htmlspecialchars($_POST['detalle'] ?? '') ?></textarea>
                </label>
                <button type="submit">Guardar registro</button>
            </form>
        </section>
        <section class="card">
            <h2>Entradas ordenadas</h2>
            <?php if (empty($entries)): ?>
                <p>No hay datos ingresados aún.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Edad</th>
                                <th>Detalle</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= htmlspecialchars($entry['nombre']) ?></td>
                                    <td><?= htmlspecialchars($entry['email']) ?></td>
                                    <td><?= htmlspecialchars($entry['edad']) ?></td>
                                    <td><?= htmlspecialchars($entry['detalle']) ?></td>
                                    <td><?= htmlspecialchars($entry['fecha']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
