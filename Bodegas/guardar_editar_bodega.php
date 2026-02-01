<?php
include 'conexion.php';
include 'funciones_bodega.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: listar_bodegas.php");
    exit();
}

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$dotacion = $_POST['dotacion'];
$estado = $_POST['estado'];
$encargados_seleccionados = $_POST['encargados'] ?? [];

EditarBodega($conexion, $id, $nombre, $direccion, $dotacion, $estado);
EditarEncargadoBodega($conexion, $id, $encargados_seleccionados);

header("Location: listar_bodegas.php?editado=1");
exit();