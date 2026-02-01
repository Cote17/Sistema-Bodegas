//Alertas al agregar bodegas
//Alerta de éxito
function mostrarExito() {
    Swal.fire({
        icon: 'success',
        title: 'Bodega agregada correctamente!',
        text: ' ',
        confirmButtonColor: '#28a745'
    });
}

//Alerta de error
function mostrarError(msg) {
    Swal.fire({
        icon: 'error',
        title: 'Error al agregar bodega!',
        text: msg,
        confirmButtonColor: '#dc3545'
    });
}

//Alertas al Editar una bodega
//Alerta de éxito
function mostrarExitoEditar() {
    Swal.fire({
        icon: 'success',
        title: 'Los cambios se han guardado exitosamente!',
        text: ' ',
        confirmButtonColor: '#28a745'
    });
}

//Alerta de error
function mostrarErrorEditar(msg) {
    Swal.fire({
        icon: 'error',
        title: 'No se pudieron guardar los cambios!',
        text: msg,
        confirmButtonColor: '#dc3545'
    });
}

//Alertas de eliminar bodega
//Alerta de confirmación de eliminar
function confirmarEliminar(id) {
    Swal.fire({
        title: 'Desea eliminar bodega?',
        text: '',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'eliminar_bodega.php?id=' + id;
        }
    })
}

//Alerta de éxito
function mostrarExitoEliminar() {
    Swal.fire({
        icon: 'success',
        title: 'Bodega eliminada correctamente',
        confirmButtonColor: '#28a745'
    });
}

//Alerta de error
function mostrarErrorEliminar() {
    Swal.fire({
        icon: 'error',
        title: 'Error al eliminar bodega',
        confirmButtonColor: '#dc3545'
    });
}