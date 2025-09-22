<?php
include_once 'conexion.php';

if (isset($_GET['RUC'])) {
    $ruc = $_GET['RUC'];

    $sql = "SELECT * FROM empresa WHERE RUC='$ruc'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $empresa = $resultado->fetch_assoc();
    } else {
        echo "Empresa no encontrada.";
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevo_ruc = $_POST['RUC'];
    $nombre = $_POST['Nombre'];
    $telefono = $_POST['telefono'];

    $sql_update = "UPDATE empresa 
                   SET RUC='$nuevo_ruc', Nombre='$nombre', telefono='$telefono' 
                   WHERE RUC='$ruc'";
    
    if ($conexion->query($sql_update) === TRUE) {
        header("Location: ver_empresas.php");
        exit;
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Empresa</title>
  <link rel="stylesheet" href="estilos.css">
  <style>
    .form-container {
      width: 400px;
      margin: 50px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
      color: #34495e;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
      font-size: 14px;
    }

    input:focus {
      border-color: #2980b9;
    }

    .botones {
      display: flex;
      justify-content: space-between;
    }

    .btn-primario {
      background-color: #27ae60;
      color: white;
    }

    .btn-primario:hover {
      background-color: #1e8449;
    }

    .btn-secundario {
      background-color: #7f8c8d;
      color: white;
    }

    .btn-secundario:hover {
      background-color: #606d6e;
    }

    /* Header con logo */
    .header {
      display: flex;
      align-items: center;
      background-color: #2a1b9b;
      padding: 15px;
      color: white;
    }

    .header img {
      height: 50px;
      margin-right: 15px;
    }

    .header h1 {
      margin: 0;
      font-size: 20px;
    }
  </style>
</head>
<body>

  <!-- Franja superior con logo -->
  <div class="header">
    <img src="../logo_ers.png" alt="Logo de la empresa">
    <h1>Editar Empresa</h1>
  </div>

  <!-- Formulario -->
  <div class="form-container">
    <h2>Modificar Datos</h2>
    <form method="post">
      <label>RUC:</label>
      <input type="text" name="RUC" value="<?php echo $empresa['RUC']; ?>" required>

      <label>Nombre:</label>
      <input type="text" name="Nombre" value="<?php echo $empresa['Nombre']; ?>" required>

      <label>Teléfono:</label>
      <input type="text" name="telefono" value="<?php echo $empresa['telefono']; ?>" required>

      <div class="botones">
        <button type="submit" class="btn-primario">Guardar</button>
        <a href="ver_empresas.php"><button type="button" class="btn-secundario">Cancelar</button></a>
      </div>
    </form>
  </div>

</body>
</html>
