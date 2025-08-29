<?php
session_start();

include 'conexion.php';

// Verificar si hay una sesión activa
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit; // Detener la ejecución si no hay sesión
}

$sql = "SELECT nomina, nombre, planta FROM usuarios_sistema WHERE correo = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];
$planta1 = $row['planta'];



// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Incluir el archivo de conexión a la base de datos

    // Recibir los datos del formulario
    $usuario_responsable = $_POST['usuario_responsable'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $planta_origen = $_POST['planta_origen'];
    $planta_enviar = $_POST['planta_enviar'];
    $localidad_enviar = $_POST['localidad'];
    $equipo_enviar = $_POST['equipo_enviar'];

    $sql = "SELECT planta, usuario_asignado, localidad  FROM equipos WHERE servicetag = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $equipo_enviar);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $planta_equipo_enviar = $row['planta'];
    $usuario_asignado_validar = $row['usuario_asignado'];
    $localidad_origen = $row['localidad'];


    if ($planta_enviar == $planta1) {
        echo "<script>
                alert('No puedes transferir equipos a la misma planta');
                history.back();
              </script>";
        exit(); // Detener la ejecución aquí

    } else {

        if ($usuario_asignado_validar !== '0') {
            echo "<script>
                alert('No puedes transferir este equipo aun tiene un usuario asignado');
                history.back();
              </script>";
            exit(); // Detener la ejecución aquí
        } else {

            if ($planta_equipo_enviar !== $planta1) {
                echo "<script>
                alert('No puedes transferir equipos de otras plantas, solo de la planta $planta1');
                history.back();
              </script>";
                exit(); // Detener la ejecución aquí
            } else {

                // Preparar la consulta SQL para insertar los datos
                $sql = "INSERT INTO tranferencias (usuario_responsable, nombre_usuario,planta_origen, localidad_origen, planta_enviar, localidad_enviar, equipo_enviar, status_transferencia) VALUES ('$usuario_responsable','$nombre_usuario','$planta_origen', '$localidad_origen','$planta_enviar','$localidad_enviar','$equipo_enviar','EN CAMINO')";

                // Preparar la consulta SQL para insertar los datos al historial
                $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 realizo una nueva transferencia dirigida a la planta $planta_enviar y a la localidad $localidad_enviar.','TRANSFERENCIAS')";

                // Preparar la consulta SQL para insertar los datos al historial del equipo
                $sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada, planta, tipo) VALUES ('$equipo_enviar','Se ha transferido el equipo $equipo_enviar de la planta $planta_origen y la localidad $localidad_origen a la planta $planta_enviar y la localidad $localidad_enviar.','TRANSFERENCIAS','$planta1','TRANSFERIDO')";


                $sql3 = "UPDATE equipos SET status_equipo='EN TRANSFERENCIA', planta='PENDIENTE DE LLEGAR A PLANTA $planta_enviar' WHERE servicetag='$equipo_enviar'";

                // Ejecutar la consulta SQL
                if ($conn->query($sql) and $conn->query($sql1) === TRUE and $conn->query($sql2) === TRUE and $conn->query($sql3) === TRUE) {
                    header("Location: 3.1.Transferencias.php");
                    exit();
                } else {
                    echo "Error al registrar el usuario: " . $conn->error;
                }

                // Cerrar la conexión a la base de datos
                $conn->close();

            }
        }
    }


}
