<?php
session_start();

include 'conexion.php';

// OBTENER DATOS DEL USUARIO QUE REALIZA MODIFICACIONES
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit;
}

// Obtener datos del usuario que realiza la actualización
$sql = "SELECT nomina, nombre, nivel FROM usuarios_sistema WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];
$nivel1 = $row['nivel'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        isset($_POST['nomina']) && isset($_POST['correo']) && isset($_POST['contraseña']) &&
        isset($_POST['nombre']) && isset($_POST['puesto']) && isset($_POST['direccion']) &&
        isset($_POST['area']) && isset($_POST['planta']) &&
        isset($_POST['rol']) && isset($_POST['nivel']) && isset($_POST['encargado_tic'])
    ) {
        // Obtener los datos nuevos del formulario
        $nomina = $_POST['nomina'];
        $correo = $_POST['correo'];
        $contraseña = $_POST['contraseña'];
        $nombre = $_POST['nombre'];
        $puesto = $_POST['puesto'];
        $direccion = $_POST['direccion'];
        $area = $_POST['area'];
        $planta = $_POST['planta'];
        $rol = $_POST['rol'];
        $nivel = $_POST['nivel'];
        $encargado_tic = $_POST['encargado_tic'];

        // Obtener los datos anteriores del usuario
        $sql_datos_antes = "SELECT * FROM usuarios_sistema  WHERE nomina = ?";
        $stmt = $conn->prepare($sql_datos_antes);
        $stmt->bind_param("i", $nomina);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        // Comparar y registrar cambios en la tabla 'historiales'
        $campos = [
            'correo' => 'Correo',
            'contraseña' => 'Contraseña',
            'nombre' => 'Nombre',
            'puesto' => 'Puesto',
            'direccion' => 'Dirección',
            'area' => 'Área',
            'planta' => 'Planta',
            'rol' => 'Rol',
            'nivel' => 'Nivel',
            'encargado_tic' => 'Encargado TIC'
        ];


        if ($row['nivel'] != $nivel) {

            if ($nomina == $nomina1) {
                if ($nivel1 != 'NIVEL 4') {
                    echo "<script>
                    alert('NO TIENES EL NIVEL NECESARIO PARA CAMBIAR TU NIVEL DE USUARIO ');
                    history.back();
                    </script>";
                    exit();
                } else {
                    foreach ($campos as $campo => $etiqueta) {
                        if ($row[$campo] != $$campo) {
                            $actividad = "$nombre1 actualizó el campo $etiqueta de '{$row[$campo]}' a '{$$campo}' para el usuario con nómina $nomina";
                            $sql_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                                              VALUES (?, ?, ?, 'USUARIOS DEL SISTEMA')";
                            $stmt_historial = $conn->prepare($sql_historial);
                            $stmt_historial->bind_param("iss", $nomina1, $nombre1, $actividad);
                            if (!$stmt_historial->execute()) {
                                echo "Error al registrar en el historial: " . $conn->error;
                            }
                            $stmt_historial->close();
                        }
                    }

                    // Actualizar los datos del usuario
                    $sql = "UPDATE usuarios_sistema SET correo=?, contraseña=?, nombre=?, puesto=?, direccion=?, area=?, 
                            planta=?, rol=?, nivel=?, encargado_tic=? WHERE nomina=?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param(
                        "sssssssssss",
                        $correo,
                        $contraseña,
                        $nombre,
                        $puesto,
                        $direccion,
                        $area,
                        $planta,
                        $rol,
                        $nivel,
                        $encargado_tic,
                        $nomina
                    );

                    if ($stmt->execute()) {
                        header("Location: 1.1.UsuariosComunes.php");
                        exit();
                    } else {
                        echo "Error al actualizar el usuario: " . $conn->error;
                    }

                    $stmt->close();
                }
            } else {
                foreach ($campos as $campo => $etiqueta) {
                    if ($row[$campo] != $$campo) {
                        $actividad = "$nombre1 actualizó el campo $etiqueta de '{$row[$campo]}' a '{$$campo}' para el usuario con nómina $nomina";
                        $sql_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                                          VALUES (?, ?, ?, 'USUARIOS DEL SISTEMA')";
                        $stmt_historial = $conn->prepare($sql_historial);
                        $stmt_historial->bind_param("iss", $nomina1, $nombre1, $actividad);
                        if (!$stmt_historial->execute()) {
                            echo "Error al registrar en el historial: " . $conn->error;
                        }
                        $stmt_historial->close();
                    }
                }

                // Actualizar los datos del usuario
                $sql = "UPDATE usuarios_sistema SET correo=?, contraseña=?, nombre=?, puesto=?, direccion=?, area=?, 
                        planta=?, rol=?, nivel=?, encargado_tic=? WHERE nomina=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "sssssssssss",
                    $correo,
                    $contraseña,
                    $nombre,
                    $puesto,
                    $direccion,
                    $area,
                    $planta,
                    $rol,
                    $nivel,
                    $encargado_tic,
                    $nomina
                );

                if ($stmt->execute()) {
                    header("Location: 1.1.UsuariosComunes.php");
                    exit();
                } else {
                    echo "Error al actualizar el usuario: " . $conn->error;
                }

                $stmt->close();
            }

        } else {


            if ($row['planta'] != $planta) {

                if ($nivel1 == 'NIVEL 1' || $nivel1 == 'NIVEL 2') {
                    echo "<script>
                alert('EL USUARIO NO SE PUDO SER TRANSFERIDO - NO TIENES EL NIVEL NECESARIO PARA REALIZAR ESTA OPERACION');
                history.back();
              </script>";
                    exit();
                } else {

                    $sql_validacion_equipos_asignados = "SELECT * FROM equipos WHERE usuario_asignado = '$nomina'";
                    $result1 = $conn->query($sql_validacion_equipos_asignados);

                    if ($result1->num_rows > 0) {
                        echo "<script>
                alert('EL USUARIO NO SE PUDO SER TRANSFERIDO - El usuario tiene equipos asignados, por favor actualiza el dato de Usuario Asignado a SIN ASIGNAR de los equipos que tiene asignados el usuario');
                history.back();
              </script>";
                        exit();
                    } else {


                        foreach ($campos as $campo => $etiqueta) {
                            if ($row[$campo] != $$campo) {
                                $actividad = "$nombre1 actualizó el campo $etiqueta de '{$row[$campo]}' a '{$$campo}' para el usuario con nómina $nomina";
                                $sql_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                                          VALUES (?, ?, ?, 'USUARIOS DEL SISTEMA')";
                                $stmt_historial = $conn->prepare($sql_historial);
                                $stmt_historial->bind_param("iss", $nomina1, $nombre1, $actividad);
                                if (!$stmt_historial->execute()) {
                                    echo "Error al registrar en el historial: " . $conn->error;
                                }
                                $stmt_historial->close();
                            }
                        }

                        // Actualizar los datos del usuario
                        $sql = "UPDATE usuarios_sistema SET correo=?, contraseña=?, nombre=?, puesto=?, direccion=?, area=?, 
                         planta=?, rol=?, nivel=?, encargado_tic=? WHERE nomina=?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param(
                            "sssssssssss",
                            $correo,
                            $contraseña,
                            $nombre,
                            $puesto,
                            $direccion,
                            $area,
                            $planta,
                            $rol,
                            $nivel,
                            $encargado_tic,
                            $nomina
                        );

                        if ($stmt->execute()) {
                            header("Location: 1.1.UsuariosComunes.php");
                            exit();
                        } else {
                            echo "Error al actualizar el usuario: " . $conn->error;
                        }

                        $stmt->close();
                    }
                }
            } else {
                foreach ($campos as $campo => $etiqueta) {
                    if ($row[$campo] != $$campo) {
                        $actividad = "$nombre1 actualizó el campo $etiqueta de '{$row[$campo]}' a '{$$campo}' para el usuario con nómina $nomina";
                        $sql_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                                      VALUES (?, ?, ?, 'USUARIOS DEL SISTEMA')";
                        $stmt_historial = $conn->prepare($sql_historial);
                        $stmt_historial->bind_param("iss", $nomina1, $nombre1, $actividad);
                        if (!$stmt_historial->execute()) {
                            echo "Error al registrar en el historial: " . $conn->error;
                        }
                        $stmt_historial->close();
                    }
                }

                // Actualizar los datos del usuario
                $sql = "UPDATE usuarios_sistema SET correo=?, contraseña=?, nombre=?, puesto=?, direccion=?, area=?, 
                    planta=?, rol=?, nivel=?, encargado_tic=? WHERE nomina=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "sssssssssss",
                    $correo,
                    $contraseña,
                    $nombre,
                    $puesto,
                    $direccion,
                    $area,
                    $planta,
                    $rol,
                    $nivel,
                    $encargado_tic,
                    $nomina
                );

                if ($stmt->execute()) {
                    header("Location: 1.1.UsuariosComunes.php");
                    exit();
                } else {
                    echo "Error al actualizar el usuario: " . $conn->error;
                }

                $stmt->close();
            }
        }
    } else {
        echo "No se han recibido todos los campos necesarios para actualizar el usuario.";
    }
} else {
    echo "No se ha enviado el formulario de actualización.";
}

$conn->close();
