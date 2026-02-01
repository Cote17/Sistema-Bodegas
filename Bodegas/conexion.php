<?php
$host = "localhost";
$dbname = "bodegas_bd";
$user = "postgres";
$password = "postgres"; //Cambiar por su contraseña

try {
    $conexion = new PDO(
        "pgsql:host=$host;dbname=$dbname",
        $user,
        $password
    );
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}