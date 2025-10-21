<?php
session_start();

// Credenciales por defecto
$usuario_correcto = 'admin';
$password_correcto = 'admin123'; // En un caso real, esto debería estar hasheado

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validar credenciales
    if ($usuario === $usuario_correcto && $password === $password_correcto) {
        // Credenciales correctas, crear sesión
        $_SESSION['autenticado'] = true;
        $_SESSION['usuario'] = $usuario;
        header("Location: dashboard.php");
        exit();
    } else {
        // Credenciales incorrectas
        header("Location: login.php?error=1");
        exit();
    }
} else {
    // Si alguien intenta acceder directamente a este archivo
    header("Location: login.php");
    exit();
}
?>