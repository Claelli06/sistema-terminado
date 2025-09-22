<?php

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

$usuarioCorrecto = "Liliana";
$contrasenaCorrecta = "123456";

if ($usuario === $usuarioCorrecto && $contrasena === $contrasenaCorrecta) {
    echo "✅ Bienvenido $usuario";
    header("Location: ../html/index.html"); 
    exit;
} else {
    echo " Usuario o contraseña incorrectos";
}
?>
