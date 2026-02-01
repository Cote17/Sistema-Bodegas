<?php
include 'conexion.php';
include 'funciones_bodega.php';

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: listar_bodegas.php");
    exit();
}

$bodega = ObtenerBodegaPorId($conexion, $id);
$encargados = ObtenerEncargados($conexion);
$encargados_actuales = ObtenerEncargadosDeBodega($conexion, $id);

if(!$bodega){
    header("Location: listar_bodegas.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Editar Bodega</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>

    <body>
        <header></header>

        <div class="contenedor">
            <h2>Editar Bodega</h2>

            <div class="contenedor-formulario">
                <form method="POST" action="guardar_editar_bodega.php" class="form-editar" onsubmit="return validarEditarBodega(event)" novalidate>
                    <input type="hidden" name="id" value="<?= $bodega['id'] ?>">

                    <label>Nombre: <span id="error-nombre" class="mensaje-error"></span></label>
                    <input type="text" name="nombre" value="<?= htmlspecialchars($bodega['nombre']) ?>" required>

                    <label>Dirección: <span id="error-direccion" class="mensaje-error"></span></label>
                    <input type="text" name="direccion" value="<?= htmlspecialchars($bodega['direccion']) ?>" required>

                    <label>Dotación: <span id="error-dotacion" class="mensaje-error"></span></label>
                    <input type="number" name="dotacion" value="<?= $bodega['dotacion'] ?>" required>

                    <label>Encargado/s: <span id="error-encargados" class="mensaje-error"></span></label>
                    <div class="checkbox">
                        <?php foreach ($encargados as $encargado): ?>
                            <div class="check">
                                <input type="checkbox" name="encargados[]" value="<?= $encargado['id'] ?>"
                                    <?= in_array($encargado['id'], $encargados_actuales) ? 'checked' : '' ?>>
                                <span><?= htmlspecialchars($encargado['nombre_completo']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="estado">
                        <label>Estado Bodega:</label>
                        <select name="estado">
                            <option value="Activada" <?= $bodega['estado'] === 'Activada' ? 'selected' : '' ?>>Activada</option>
                            <option value="Desactivada" <?= $bodega['estado'] === 'Desactivada' ? 'selected' : '' ?>>Desactivada</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-guardar">Guardar Cambios</button>
                    <a href="listar_bodegas.php" class="btn-cancelar">Cancelar</a>
                </form>
            </div>
        </div>

        <footer>
            <p>Bodegas@</p>
        </footer>
        
        <script src="js/validaciones.js?v=1.5"></script>

    </body>

</html>