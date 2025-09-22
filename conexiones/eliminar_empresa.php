<?php
include_once 'conexion.php';

if (isset($_GET['RUC'])) {
    $ruc = $_GET['RUC'];

    $sql = "DELETE FROM empresa WHERE RUC='$ruc'";

    if ($conexion->query($sql) === TRUE) {
        header("Location: ver_empresas.php");
        exit;
    } else {
        echo "Error al eliminar: " . $conexion->error;
    }
} else {
    echo "RUC no proporcionado.";
}

$conexion->close();
?>
