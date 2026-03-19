<?php
include 'conexion.php';

if (isset($_POST['registrar'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];

    // Encriptar contraseña
    $password_encriptada = password_hash($password, PASSWORD_BCRYPT);

    // Verificar si el email ya existe
    $verificar = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email='$email'");
    if (mysqli_num_rows($verificar) > 0) {
        echo '<script>alert("Este correo ya está registrado"); window.location="tu_pagina.html";</script>';
        exit();
    }

    $query = "INSERT INTO usuarios (nombre, email, password) VALUES ('$nombre', '$email', '$password_encriptada')";
    
    if (mysqli_query($conexion, $query)) {
        echo '<script>alert("Usuario registrado con éxito"); window.location="tu_pagina.html";</script>';
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>