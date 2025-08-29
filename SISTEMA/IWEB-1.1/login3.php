<?php
session_start();

require_once 'conexion.php';

$username = $_POST["correo"];
$password = $_POST["contraseña"];

$sql = "SELECT * FROM usuarios WHERE correo = '$username' AND contraseña = '$password' ";
$result = $conn->query($sql);

$sqlrol1 ="SELECT * FROM usuarios WHERE correo = '$username' AND rol = 'USUARIO TIC' ";
$resultrol1= $conn->query($sqlrol1);

$sqlrol2 ="SELECT * FROM usuarios WHERE correo = '$username' AND rol = 'AUDITOR' ";
$resultrol2= $conn->query($sqlrol2);

$sqlrol3 ="SELECT * FROM usuarios WHERE correo = '$username' AND rol = 'SEGURIDAD' ";
$resultrol3= $conn->query($sqlrol3);



if ($result -> num_rows >0){


    if($resultrol1 -> num_rows >0){
        $_SESSION['username'] = $username; // Guardar el valor de $username en la sesión
        echo "<script>window.location.href = '1.PaginaInicio.php';</script>";
    }
    else if($resultrol2 -> num_rows >0){
        $_SESSION['username'] = $username; // Guardar el valor de $username en la sesión
        echo "<script>window.location.href = '1.PaginaInicio.php';</script>";
    }
    else if($resultrol3 -> num_rows >0){
        $_SESSION['username'] = $username; // Guardar el valor de $username en la sesión
        echo "<script>window.location.href = '1.PaginaInicio.php';</script>";
    }
    else{
        echo "<script>alert('Tu usuario no esta autorizado a acceder al Sistema.');</script>";
        echo "<script>window.location.href = 'index.html';</script>";
        exit();
    }

}else {
    echo "<script>alert('Nombre de usuario o contraseña incorrectos');</script>";
    echo "<script>window.location.href = 'index.html';</script>";
    exit();
}

$conn->close();

?>