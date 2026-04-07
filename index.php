<?php
session_start();
$users = [
    'admin' => password_hash('admin123', PASSWORD_DEFAULT),
    'usuario' => password_hash('lab2026', PASSWORD_DEFAULT)
];
$errors = [];
if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
    header('Location: dashboard.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '') {
        $errors[] = 'El nombre de usuario es obligatorio.';
    }
    if ($password === '') {
        $errors[] = 'La contraseña es obligatoria.';
    }
    if (empty($errors)) {
        if (isset($users[$username]) && password_verify($password, $users[$username])) {
            $_SESSION['authenticated'] = true;
            $_SESSION['username'] = $username;
            header('Location: dashboard.php');
            exit;
        }
        $errors[] = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Control de Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Login</h1>
        <p>Ingresa con un usuario guardado previamente para ver la aplicación.</p>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" novalidate>
            <label>
                Usuario
                <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="Ingresa tu usuario" required>
            </label>
            <label>
                Contraseña
                <input type="password" name="password" placeholder="Ingresa tu contraseña" required>
            </label>
            <button type="submit">Ingresar</button>
        </form>
        <section class="help">
            <h2>Usuarios predefinidos</h2>
            <p><strong>admin</strong> / admin123</p>
            <p><strong>usuario</strong> / lab2026</p>
        </section>
    </main>
</body>
</html>
