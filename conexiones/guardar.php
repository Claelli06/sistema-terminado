<?php
$conn = new mysqli("localhost", "root", "", "sistema_inscripciones");

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Recibir datos del formulario
$curso       = $_POST['curso'] ?? '';
$instructor  = $_POST['instructor'] ?? '';
$modalidad   = $_POST['modalidad'] ?? '';
$proyecto    = $_POST['proyecto'] ?? '';
$capacidad   = $_POST['capacidad'] ?? 0;
$aula        = $_POST['aula'] ?? '';
$dia         = $_POST['dia'] ?? '';          
$hora_inicio = $_POST['hora_inicio'] ?? '';  
$hora_fin    = $_POST['hora_fin'] ?? '';
$enlace      = $_POST['enlace'] ?? '';   


$stmt = $conn->prepare("INSERT INTO horario (curso, instructor, modalidad, proyecto, capacidad, aula, dia, hora_inicio, hora_fin, enlace) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssisssss", $curso, $instructor, $modalidad, $proyecto, $capacidad, $aula, $dia, $hora_inicio, $hora_fin, $enlace);

if ($stmt->execute()) {
    header("Location: horario.php?msg=guardado");
    exit;
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
