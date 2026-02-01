<?php
include 'conexion.php';
include 'funciones_bodega.php';

$encargados = ObtenerEncargados($conexion);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agregar Bodega</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <header></header>
    <div class="contenedor">
        <h2>Agregar nueva bodega:</h2>

        <div class="contenedor-formulario">
            <form method="POST" action="guardar_bodegas.php" class="form-agregar" onsubmit="return validarAgregarBodega(event)" novalidate>
                <label>Código: <span id="error-codigo" class="mensaje-error"></span></label>
                <input type="text" name="codigo" maxlength="5" required>

                <label>Nombre: <span id="error-nombre" class="mensaje-error"></span></label>
                <input type="text" name="nombre" maxlength="100" required>

                <label>Dirección: <span id="error-direccion" class="mensaje-error"></span></label>
                <input type="text" name="direccion" required>

                <label>Dotación: <span id="error-dotacion" class="mensaje-error"></span></label>
                <input type="number" name="dotacion" required>

                <label>Encargado/s: <span id="error-encargados" class="mensaje-error"></span></label>
                <div class="checkbox">
                    <?php foreach ($encargados as $encargado): ?>
                        <div class="check">
                            <input type="checkbox" name="encargados[]" value="<?= $encargado['id'] ?>">
                            <span><?= htmlspecialchars($encargado['nombre_completo']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn-guardar">Agregar Bodega</button>
                <a href="listar_bodegas.php" class="btn-cancelar">Cancelar</a>
            </form>
        </div>
        
    </div>

    <footer>
        <p>Bodegas@</p>
    </footer>

    <!-- Librería SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="js/alertas.js?v=1.1"></script>
    
    <script src="js/validaciones.js"></script>
    
    <?php
    if (isset($_GET['error'])) {
        $msg = htmlspecialchars($_GET['error']);
        echo "<script>mostrarError('$msg');</script>";
    }
    ?>

</body>

</html>