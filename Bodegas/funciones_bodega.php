<?php
//Listar Bodegas
//Se utiliza la función STRING_AGG para agrupar los datos de los encargados
function ObtenerListadoBodegas($conexion, $estado = 'todos'){
    $sql = "
    SELECT b.id, b.codigo, b.nombre, b.direccion, b.dotacion, 
        STRING_AGG(
            e.nombre ||' '|| e.apellido_paterno ||' '|| e.apellido_materno,', '
        ) AS encargados, b.fecha_creacion, b.estado
    FROM bodega b LEFT JOIN bodega_encargado be on b.id = be.bodega_id
    LEFT JOIN encargado e ON e.id = be.encargado_id
    ";

    if ($estado !== 'todos') {
        $sql .= " WHERE b.estado = :estado";
    }

    $sql .= "
        GROUP BY b.id
        ORDER BY b.codigo
    ";

    $stmt = $conexion->prepare($sql);

    if ($estado !== 'todos') {
        $stmt->bindParam(':estado', $estado);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//Obtener Bodega por id
//Recupera los datos básicos de una bodega mediante su ID único
function ObtenerBodegaPorId($conexion, $id){
    $sql = "
        SELECT id, codigo, nombre, direccion, dotacion, estado
        FROM bodega
        WHERE id = :id
    ";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Editar Bodega
//Actualiza la información de una bodega existente
function EditarBodega($conexion, $id, $nombre, $direccion, $dotacion, $estado){
    $sql ="
        UPDATE bodega
        SET nombre = :nombre,
            direccion = :direccion,
            dotacion = :dotacion,
            estado = :estado
        WHERE id = :id
    ";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':direccion', $direccion);
    $stmt->bindParam(':dotacion', $dotacion);
    $stmt->bindParam(':estado', $estado);
    $stmt->bindParam(':id', $id);

    $stmt->execute();
}

//Obtener todos los Enxargados
//Obtiene los encargados registrados, concatenando nombre y apellidos para mostrar el nombre completo
function ObtenerEncargados($conexion){
    $sql = "
        SELECT id, nombre ||' '|| apellido_paterno ||' '|| apellido_materno AS nombre_completo
        FROM encargado
        ORDER BY nombre
        ";

        $stmt = $conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//Obtener Encargados de Bodega
//Devuelve únicamente los Ids de los encargados que están asignados a una bodega
function ObtenerEncargadosDeBodega($conexion, $bodega_id){
    $sql = "
        SELECT e.id
        FROM encargado e
        JOIN bodega_encargado be ON e.id = be.encargado_id
        WHERE be.bodega_id = :bodega_id
    ";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':bodega_id', $bodega_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

//Editar Encargado de una bodega
//Actualiza la relación entre bodega y encargados.
//Primero elimina las asignaciones previas y luego inserta las nuevas seleccionadas
function EditarEncargadoBodega($conexion, $bodega_id, $encargados_ids = []){
    $sqlDelete = "DELETE FROM bodega_encargado WHERE bodega_id = :bodega_id";
    $stmt = $conexion->prepare($sqlDelete);
    $stmt->bindParam(':bodega_id', $bodega_id);
    $stmt->execute();

    $sqlInsert = "
        INSERT INTO bodega_encargado (bodega_id, encargado_id)
        VALUES (:bodega_id, :encargado_id)
    ";

    $stmt = $conexion->prepare($sqlInsert);
    
    foreach($encargados_ids as $eid){
        $stmt->bindParam(':bodega_id', $bodega_id);
        $stmt->bindParam(':encargado_id', $eid);
        $stmt->execute();
    }
}

//Eliminar bodega
//Realiza eliminación de las dependencias en la tabla intermedia
function EliminarBodega($conexion, $id){
    //Eliminar relación con encargados
    $sqlRelacion = "DELETE FROM bodega_encargado WHERE bodega_id = ?";
    $stmt1 = $conexion->prepare($sqlRelacion);
    $stmt1->execute([$id]);

    //Eliminar la bodega
    $sqlBodega = "DELETE FROM bodega WHERE id = ?";
    $stmt2 = $conexion->prepare($sqlBodega);
    return $stmt2->execute([$id]);
}