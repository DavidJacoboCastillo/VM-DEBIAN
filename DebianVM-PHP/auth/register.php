<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>
    <h2>Registro de Usuario</h2>
    <form method="post" action="../controller/registerController.php">
        <div>
            <label>Nombre</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>
        
        <div>
            <label>Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        
        <div>
            <label>Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        
        <div>
            <button type="submit">Registrarse</button>
        </div>
    </form>
    
    <p>¿Ya tienes cuenta? <a href="../index.php">Inicia sesión aquí</a></p>
</body>
</html>
