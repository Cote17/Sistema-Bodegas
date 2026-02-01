<?php
include 'conexion.php';
include 'funciones_bodega.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){

    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $dotacion = $_POST['dotacion'];
    $encargados_seleccionados = $_POST['encargados'] ?? [];

    try{
        $sql = "INSERT INTO bodega (codigo, nombre, direccion, dotacion)
        VALUES (:codigo, :nombre, :direccion, :dotacion)";

        $stmt = $conexion->prepare($sql);

        $stmt->bindParam(':codigo', $codigo);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':dotacion', $dotacion);

        $stmt->execute();

        $id_nueva_bodega = $conexion->lastInsertId();

        EditarEncargadoBodega($conexion, $id_nueva_bodega, $encargados_seleccionados);

        header("Location: listar_bodegas.php?success=1");
        exit();
    
    }catch (PDOException $e){
        header("Location: agregar_bodegas.php?error=" . urlencode($e->getMessage()));
        exit();
    }

} else {
    header("Location: agregar_bodegas.php");
    exit();
}
?>