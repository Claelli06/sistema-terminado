<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "sistema_inscripciones";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$semana = $_GET['week'] ?? 0;
$fecha_inicio = date("Y-m-d", strtotime("monday this week $semana week"));
$fecha_fin    = date("Y-m-d", strtotime("sunday this week $semana week"));

$sql = "SELECT * FROM horario 
        WHERE dia BETWEEN '$fecha_inicio' AND '$fecha_fin'
        ORDER BY instructor, dia, hora_inicio";
$result = $conn->query($sql);

$horario = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $instructor = $row['instructor'];
        $dia = date("N", strtotime($row['dia'])); // 1=Lunes ... 7=Domingo
        $horario[$instructor][$dia][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Horario Semanal</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { background-color: #f8f9fa; }
      .table thead th {
          background-color: #0d6efd;
          color: white;
          text-align: center;
      }
      .curso {
          background: #e9f2ff;
          border-left: 4px solid #0d6efd;
          padding: 6px;
          margin-bottom: 5px;
          border-radius: 5px;
          font-size: 0.9rem;
      }
      /* Barra superior */
      .header-bar {
          background-color: #2a1b9b;
          color: white;
          padding: 10px 20px;
          display: flex;
          align-items: center;
      }
      .header-bar img {
          height: 50px;
          margin-right: 15px;
      }
      .header-bar h2 {
          margin: 0;
          font-size: 1.5rem;
          font-weight: bold;
      }
      .btn-enlace {
          display: inline-block;
          margin-top: 6px;
          padding: 5px 10px;
          background-color: #28a745;
          color: white;
          font-size: 0.8rem;
          border-radius: 6px;
          text-decoration: none;
      }
      .btn-enlace:hover {
          background-color: #1e7e34;
      }
  </style>
</head>
<body>

    <div class="header-bar">
        <img src="../logo_ers.png" alt="Logo de la empresa">
        <h2>ERS ENTRENAMIENTO Y CAPACITACIÓN - CAJAMARCA S.A.C</h2>
    </div>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="?week=<?= $semana-1 ?>" class="btn btn-outline-primary">⬅ Semana anterior</a>
        <h3 class="text-center">
            Horario (<?=date("d/m/Y", strtotime($fecha_inicio))?> - <?=date("d/m/Y", strtotime($fecha_fin))?>)
        </h3>
        <a href="?week=<?= $semana+1 ?>" class="btn btn-outline-primary">Semana siguiente ➡</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead>
                <tr>
                    <th>Instructor</th>
                    <th>Lunes</th>
                    <th>Martes</th>
                    <th>Miércoles</th>
                    <th>Jueves</th>
                    <th>Viernes</th>
                    <th>Sábado</th>
                    <th>Domingo</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($horario)) { ?>
                    <?php foreach ($horario as $instructor => $dias) { ?>
                        <tr>
                            <td class="fw-bold"><?=$instructor?></td>
                            <?php for ($d=1; $d<=7; $d++) { ?>
                                <td>
                                    <?php 
                                    if (!empty($dias[$d])) {
                                        foreach ($dias[$d] as $curso) { ?>
                                            <div class="curso">
                                                <strong><?=$curso['curso']?></strong><br>
                                                <?=$curso['hora_inicio']?> - <?=$curso['hora_fin']?><br>
                                                Aula: <?=$curso['aula']?><br>
                                                <span class="badge bg-info text-dark"><?=$curso['modalidad']?></span><br>
                                                
                                                <?php if (!empty($curso['enlace'])) { ?>
                                                    <a href="<?=$curso['enlace']?>" target="_blank" 
                                                       class="btn-enlace">🔗 Ir a la reunión</a>
                                                <?php } ?>
                                                
                                                <div class="mt-2">
                                                    <a href="editar.php?id=<?=$curso['id']?>" class="btn btn-sm btn-warning">✏ </a>
                                                    <a href="eliminar.php?id=<?=$curso['id']?>" 
                                                       onclick="return confirm('¿Seguro que quieres eliminar este curso?');" 
                                                       class="btn btn-sm btn-danger">🗑 </a>
                                                </div>
                                            </div>
                                        <?php }
                                    } else {
                                        echo "<span class='text-muted'>—</span>";
                                    }
                                    ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">No hay cursos programados esta semana</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
        
    <div class="text-center mt-4">
        <a href="../html/index.html" class="btn btn-secondary btn-lg">⬅ Volver a la página principal</a>
    </div>
</div>

</body>
</html>
