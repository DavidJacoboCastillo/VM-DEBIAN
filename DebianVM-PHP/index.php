<?php
session_start();

// Si ya está autenticado, redirigir al dashboard
if (isset($_SESSION['user_email'])) {
    header('Location: dashboard.php');
    exit;
}

$error = isset($_GET['error']) ? true : false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    
    <?php if ($error): ?>
        <p style="color: red;">Email o contraseña incorrectos</p>
    <?php endif; ?>
    
    <form method="post" action="./controller/loginController.php">
        <div>
            <label>Email</label>
            <input type="text" name="email" id="email" required>
        </div>
        
        <div>
            <label>Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        
        <div>
            <button type="submit">Iniciar Sesión</button>
        </div>
    </form>
    
    <p>¿No tienes cuenta? <a href="./auth/register.php">Regístrate aquí</a></p>
</body>
</html>