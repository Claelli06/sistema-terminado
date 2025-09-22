<?php
$conn = new mysqli("localhost", "root", "", "sistema_inscripciones");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM horario WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: horario.php");
    exit;
} else {
    echo "❌ Error al eliminar: " . $conn->error;
}

$conn->close();
?>
