<?php

require_once __DIR__ . '/../models/user.php';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hashear la contraseña
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $user = new User();
    
    // Insertar el usuario
    if ($user->insert($nombre, $email, $hashedPassword)) {
        // Iniciar sesión automáticamente después del registro
        session_start();
        $_SESSION['user_email'] = $email;
        $_SESSION['user_nombre'] = $nombre;
        
        header('Location: ../dashboard.php');
        exit;
    } else {
        echo "Error al registrar el usuario";
    }
}
