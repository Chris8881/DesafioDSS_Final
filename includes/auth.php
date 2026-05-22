<?php

// Inicia la sesión para acceder
// a las variables guardadas del usuario
session_start();

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {

    // Si no existe sesión,
    // lo redirige al login
    header("Location: /Inventario_DSS/login/login.php");

    // Detiene la ejecución
    exit();
}
