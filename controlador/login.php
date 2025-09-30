<?php
include "../../modelo/conexion.php";
session_start();

if(!empty($_POST["btningresar"])){
    if(!empty($_POST["usuario"]) && !empty($_POST["password"])){
        $usuario = $_POST["usuario"];
        $password = md5($_POST["password"]); // Encriptar la contraseña

        $sql = $conexion->query("SELECT * FROM usuario WHERE usuario = '$usuario' AND password = '$password'");

        if($datos=$sql->fetch_object()){
            $_SESSION['id_usuario'] = $datos->id_usuario;
            $_SESSION['nombre'] = $datos->nombre;
            $_SESSION['apellido'] = $datos->apellido;
            header("Location: ../inicio.php");
            exit(); 
        }else{
            echo "<div class='alert alert-danger'>El usuario y/o la contraseña son incorrectos</div>";
        }
    }else{
        echo "<div class='alert alert-danger'>El usuario y/o la contraseña estan vacios</div>";
    }
}



?>