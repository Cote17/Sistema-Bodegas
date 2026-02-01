<?php

include 'conexion.php';
include 'funciones_bodega.php';

$estadoFiltro = $_GET['estado'] ?? 'todos';
$bodegas = ObtenerListadoBodegas($conexion, $estadoFiltro);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Bodegas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <header></header>

    <div class="contenedor">
        <h2>Lista de Bodegas</h2>

        <div class="filtro">
            <form method="GET" class="form-filtro">
                <label>Filtrar por estado: </label>

                <select name="estado">
                    <option value="todos" <?= $estadoFiltro == 'todos' ? 'selected' : '' ?>>Todos</option>
                    <option value="Activada" <?= $estadoFiltro == 'Activada' ? 'selected' : '' ?>>Activada</option>
                    <option value="Desactivada" <?= $estadoFiltro == 'Desactivada' ? 'selected' : '' ?>>Desactivada</option>
                </select>

                <button type="submit" class="btn-filtrar">Filtrar</button>
            </form>

            <a href="agregar_bodegas.php" class="btn-añadir">Añadir nueva bodega</a>
        </div>

        <table class="tabla-bodegas">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Dotación</th>
                    <th>Encargado(s)</th>
                    <th>Fecha creación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($bodegas) > 0): ?>
                    <?php foreach ($bodegas as $bodega): ?>
                        <tr>
                            <td><?= htmlspecialchars($bodega['codigo']) ?></td>
                            <td><?= htmlspecialchars($bodega['nombre']) ?></td>
                            <td><?= htmlspecialchars($bodega['direccion']) ?></td>
                            <td><?= $bodega['dotacion'] ?></td>
                            <td><?= $bodega['encargados'] ?? 'Sin encargado' ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($bodega['fecha_creacion'])) ?></td>
                            <td><?= $bodega['estado'] ?></td>
                            <td>
                                <a href="editar_bodega.php?id=<?= $bodega['id'] ?>" class="btn-editar">Editar</a>
                                <a href="#" onclick="confirmarEliminar(<?= $bodega['id'] ?>)" class="btn-eliminar">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="mensaje-vacio">No hay bodegas registradas</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="volver">
            <a href="index.php" class="btn-volver">Volver al Inicio</a>
        </div>
    </div>
    

    <footer>
        <p>Bodegas@</p>
    </footer>

    <!-- Librería SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="js/alertas.js?v=1.3"></script>

    <!-- Alerta éxito Agregar -->
    <?php
    if (isset($_GET['success'])) {
        echo "<script>mostrarExito();</script>";
    }
    ?>
    
    <!-- Alertas Editar -->
    <?php
    if (isset($_GET['editado'])) {
        echo "<script>mostrarExitoEditar();</script>";
    }
    if (isset($_GET['error'])) {
        $msg = htmlspecialchars($_GET['error']);
        echo "<script>mostrarErrorEditar('$msg');</script>";
    }
    ?>

    <!-- Alertas Eliminar -->
    <?php
    if (isset($_GET['eliminado'])) {
        echo "<script>mostrarExitoEliminar();</script>";
    }
    if (isset($_GET['error'])) {
        echo "<script>mostrarErrorEliminar();</script>";
    }
    ?>
</body>

</html>
