<?php

require_once __DIR__ . '/../models/user.php';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = new User();
    $users = $user->index();

    foreach ($users as $userData) {
        if ($userData['email'] === $email && password_verify($password, $userData['password'])) {
            // Iniciar sesión
            session_start();
            $_SESSION['user_email'] = $userData['email'];
            $_SESSION['user_nombre'] = $userData['nombre'];
            
            header('Location: ../dashboard.php');
            exit;
        }
    }
    
    // Si llegamos aquí, las credenciales son incorrectas
    header('Location: ../index.php?error=1');
    exit;
}