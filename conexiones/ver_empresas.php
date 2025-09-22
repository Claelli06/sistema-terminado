<?php
include_once 'conexion.php'; 

$sql = "SELECT RUC, Nombre, telefono, password FROM empresa";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Empresas Registradas</title>
  <link rel="stylesheet" href="../estilos/editar_empresa.css">
</head>
<body>

  <div class="header">
    <img src="../logo_ers.png" alt="Logo de la empresa">
    <h1>Empresas Registradas</h1>
  </div>

  <h2>Lista de Empresas y Contraseñas Generadas</h2>

  <table>
    <thead>
      <tr>
        <th>RUC</th>
        <th>Nombre de Empresa</th>
        <th>Teléfono</th>
        <th>Contraseña</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($resultado && $resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . htmlspecialchars($fila['RUC']) . "</td>";
          echo "<td>" . htmlspecialchars($fila['Nombre']) . "</td>";
          echo "<td>" . htmlspecialchars($fila['telefono']) . "</td>";
          echo "<td>" . htmlspecialchars($fila['password']) . "</td>";
          echo "<td>
                  <a href='editar_empresa.php?RUC=" . $fila['RUC'] . "'>
                    <button class='btn-editar'>Editar</button>
                  </a>
                  <a href='eliminar_empresa.php?RUC=" . $fila['RUC'] . "' onclick=\"return confirm('¿Seguro que deseas eliminar esta empresa?');\">
                    <button class='btn-eliminar'>Eliminar</button>
                  </a>
                </td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='5'>No hay empresas registradas.</td></tr>";
      }
      $conexion->close();
      ?>
    </tbody>
  </table>

  <div class="boton-centrado">
    <a href="../html/formulario.html">
      <button class="btn-primario">Registrar nueva empresa</button>
    </a>
  </div>
<p>

</p>
  <div class="boton-centrado">
    <a href="../html/index.html">
      <button class="btn-secundario">Volver a Página Principal</button>
    </a>
  </div>

</body>
</html>
