<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    echo '<script>alert("Por favor inicia sesión"); window.location="tu_pagina.html";</script>';
    session_destroy();
    die();
}
?>

<!DOCTYPE html>
<html>
<body>
    <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?>!</h1>
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html> 