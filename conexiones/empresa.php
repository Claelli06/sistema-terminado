<?php
include_once 'conexion.php'; 

if (!isset($conexion)) {
    die("No se estableció la conexión con la base de datos.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre   = trim($_POST['nombre']);
    $ruc      = trim($_POST['ruc']);
    $telefono = trim($_POST['telefono']);
    $password = trim($_POST['password']);

    if ($nombre == "" || $ruc == "" || $telefono == "" || $password == "") {
        echo "Todos los campos son obligatorios.";
        exit;
    }

    $sql = "INSERT INTO empresa (nombre, RUC, telefono, password) VALUES (?, ?, ?, ?)";
    $sentencia = $conexion->prepare($sql);

    if ($sentencia === false) {
        die("Error al preparar la consulta: " . $conexion->error);
    }

    $sentencia->bind_param("ssss", $nombre, $ruc, $telefono, $password);

    if ($sentencia->execute()) {
        echo "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Registro Exitoso</title>
            <style>
                /* Fondo general */
                body {
                  background-color: #e6f2ff;
                  font-family: Arial, sans-serif;
                  margin: 0;
                }

                /* Cabecera */
                .header {
                  display: flex;
                  align-items: center;
                  background-color: #2a1b9b;
                  color: white;
                  padding: 10px 20px;
                  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
                }

                .header img {
                  height: 60px;
                  margin-right: 20px;
                }

                .header h3 {
                  margin: 0;
                  font-size: 20px;
                }

                /* Recuadro */
                .formulario {
                  width: 90%;
                  max-width: 500px;
                  margin: 60px auto;
                  background-color: #ffffff;
                  border-radius: 12px;
                  padding: 30px;
                  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
                  text-align: center;
                }

                .formulario h2 {
                  margin-bottom: 25px;
                  color: #2a1b9b;
                }

                /* Botones */
                .botones {
                  display: flex;
                  justify-content: space-between;
                  gap: 10px;
                }

                .botones a {
                  flex: 1;
                  text-decoration: none;
                }

                .botones button {
                  width: 100%;
                  padding: 12px;
                  border: none;
                  border-radius: 8px;
                  font-size: 16px;
                  cursor: pointer;
                  color: white;
                  background-color: #2a1b9b;
                  transition: background-color 0.3s;
                }

                .botones button:hover {
                  background-color: #1e147a;
                }
            </style>
        </head>
        <body>
            <!-- Cabecera -->
            <div class='header'>
                <img src='../logo_ers.png' alt='Logo'> 
                <h3>Gestión de Empresas</h3>
            </div>

            <!-- Contenido principal -->
            <div class='formulario'>
                <h2>Empresa registrada correctamente</h2>
                <div class='botones'>
                    <a href='ver_empresas.php'><button>Ver Empresas</button></a>
                    <a href='../html/formulario.html'><button>Volver a Ingresar</button></a>
                </div>
            </div>
        </body>
        </html>
        ";
    } else {
        echo "Error al insertar: " . $sentencia->error;
    }

    $sentencia->close();
    $conexion->close();
} else {
    echo "Acceso no permitido.";
}
?>
