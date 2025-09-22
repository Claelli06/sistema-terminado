<?php
$conn = new mysqli("localhost", "root", "", "sistema_inscripciones");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM horario WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$curso = $result->fetch_assoc();

if (!$curso) {
    die("❌ Curso no encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curso_nombre = $_POST['curso'];
    $instructor   = $_POST['instructor'];
    $modalidad    = $_POST['modalidad'];
    $proyecto     = $_POST['proyecto'];
    $capacidad    = $_POST['capacidad'];
    $aula         = $_POST['aula'];
    $dia          = $_POST['dia'];
    $hora_inicio  = $_POST['hora_inicio'];
    $hora_fin     = $_POST['hora_fin'];
    $enlace       = $_POST['enlace'] ?? null; 

    $sql = "UPDATE horario SET 
            curso=?, instructor=?, modalidad=?, proyecto=?, capacidad=?, aula=?, dia=?, hora_inicio=?, hora_fin=?, enlace=?
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssisssssi", 
        $curso_nombre, $instructor, $modalidad, $proyecto, $capacidad, $aula, $dia, $hora_inicio, $hora_fin, $enlace, $id
    );

    if ($stmt->execute()) {
        header("Location: horario.php?msg=Curso actualizado correctamente");
        exit;
    } else {
        echo "❌ Error al actualizar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Curso</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background-color: #f8f9fa;
    }
    .header-bar {
        background-color: #2a1b9b;
        color: white;
        padding: 15px;
        display: flex;
        align-items: center;
    }
    .header-bar img {
        height: 50px;
        margin-right: 15px;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
  </style>
  <script>
    function toggleEnlace() {
      const modalidad = document.getElementById("modalidad").value;
      const enlace = document.getElementById("enlace");

      if (modalidad === "Virtual") {
        enlace.disabled = false;
        enlace.required = true;
      } else {
        enlace.disabled = true;
        enlace.required = false;
        enlace.value = "";
      }
    }
  </script>
</head>
<body onload="toggleEnlace()">
    <div class="header-bar">
        <img src="../logo_ers.png" alt="Logo de la empresa">
        <h3 class="m-0">ERS ENTRENAMIENTO Y CAPACITACIÓN - CAJAMARCA S.A.C</h3>
    </div>

    <div class="container mt-4">
        <div class="card p-4">
            <h4 class="mb-3"> Editar Curso</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Curso:</label>
                    <input type="text" name="curso" class="form-control" value="<?=$curso['curso']?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Instructor:</label>
                    <input type="text" name="instructor" class="form-control" value="<?=$curso['instructor']?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Modalidad:</label>
                    <select id="modalidad" name="modalidad" class="form-select" required onchange="toggleEnlace()">
                        <option value="Presencial" <?=$curso['modalidad']=='Presencial'?'selected':''?>>Presencial</option>
                        <option value="Virtual" <?=$curso['modalidad']=='Virtual'?'selected':''?>>Virtual</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Enlace de la reunión:</label>
                    <input type="url" id="enlace" name="enlace" class="form-control" 
                           placeholder="https://meet.google.com/xxx-xxxx-xxx" 
                           value="<?=$curso['enlace'] ?? ''?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Proyecto:</label>
                    <input type="text" name="proyecto" class="form-control" value="<?=$curso['proyecto']?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Capacidad:</label>
                    <input type="number" name="capacidad" class="form-control" value="<?=$curso['capacidad']?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Aula:</label>
                    <input type="text" name="aula" class="form-control" value="<?=$curso['aula']?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fecha:</label>
                    <input type="date" name="dia" class="form-control" value="<?=$curso['dia']?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora inicio:</label>
                        <input type="time" name="hora_inicio" class="form-control" value="<?=$curso['hora_inicio']?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora fin:</label>
                        <input type="time" name="hora_fin" class="form-control" value="<?=$curso['hora_fin']?>" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="horario.php" class="btn btn-secondary">⬅ Cancelar</a>
                    <button type="submit" class="btn btn-success">💾 Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
