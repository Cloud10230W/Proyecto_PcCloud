<?php
session_start();
include 'conexion.php';

if (isset($_POST['entrar'])) {
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];

    $consulta = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email='$email'");
    
    if (mysqli_num_rows($consulta) > 0) {
        $usuario = mysqli_fetch_assoc($consulta);
        
        // Verificar contraseña encriptada
        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario'] = $usuario['nombre'];
            header("Location: bienvenida.php"); // Página a la que entra al loguearse
        } else {
            echo '<script>alert("Contraseña incorrecta"); window.location="tu_pagina.html";</script>';
        }
    } else {
        echo '<script>alert("El usuario no existe"); window.location="tu_pagina.html";</script>';
    }
}
?>