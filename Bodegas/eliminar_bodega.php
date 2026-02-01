<?php
include 'conexion.php';
include 'funciones_bodega.php';

if(!isset($_GET['id'])) {
    header("Location: listar_bodegas.php?error=1");
    exit();
}

$id = $_GET['id'];

$eliminado = EliminarBodega($conexion, $id);

if($eliminado) {
    header("Location: listar_bodegas.php?eliminado=1");
}else{
    header("Location: listar_bodegas.php?error=1");
}
exit();