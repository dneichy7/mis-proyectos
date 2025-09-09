<?php
$host = "localhost";
$user = "root";
$pass = "secret";
$database = "motorflash";

$conexion = mysqli_connect($host, $user, $pass, $database);


if ($conexion) {
    echo "conectado";
} else {
    echo "no conectado";
}



?>