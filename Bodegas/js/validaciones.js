// Validar Agregar Bodega
function validarAgregarBodega(event) {
    const form = event.target;

    const campos = {
        codigo: form.codigo.value.trim(),
        nombre: form.nombre.value.trim(),
        direccion: form.direccion.value.trim(),
        dotacion: form.dotacion.value.trim()
    };
    const encargados = form.querySelectorAll('input[name="encargados[]"]:checked');

    document.querySelectorAll('.mensaje-error').forEach(el => {
        el.textContent = "";
        el.style.display = "none";
    });

    document.querySelectorAll('.input-error').forEach(input => {
        input.classList.remove('input-error');
    });

    if (Object.values(campos).every(v => v === "") && encargados.length === 0) {
        Swal.fire('Debe completar los campos vacíos');
        event.preventDefault();
        return false;
    }

    let error = false;

    if (campos.codigo === "") {
        errorValidar('error-codigo', 'Campo obligatorio');
        error = true;
    } else if (campos.codigo.length > 5 || !/^[a-zA-Z0-9]+$/.test(campos.codigo)) {
        errorValidar('error-codigo', 'Máximo 5 caracteres');
        error = true;
    }

    if (campos.nombre === "") {
        errorValidar('error-nombre', 'Campo obligatorio');
        error = true;
    }

    if (campos.direccion === "") {
        errorValidar('error-direccion', 'Campo obligatorio');
        error = true;
    }

    if (campos.dotacion === "" || parseInt(campos.dotacion) < 0) {
        errorValidar('error-dotacion', 'Ingrese un número válido');
        error = true;
    }

    if (encargados.length === 0) {
        errorValidar('error-encargados', 'Seleccione al menos uno');
        error = true;
    }

    if (error) {
        event.preventDefault();
        return false;
    }

    return true;
}

function errorValidar(id, mensaje) {
    const el = document.getElementById(id);
    if (el) {
        el.textContent = " * " + mensaje;
        el.style.display = "inline";
        el.style.color = "red";

        const campoName = id.replace('error-', '');
        const input = document.getElementsByName(campoName)[0];
        if (input) {
            input.classList.add('input-error');
        }
    }
}

// Validar Editar Bodega
function validarEditarBodega(event) {
    const form = event.target;

    const campos = {
        nombre: form.nombre.value.trim(),
        direccion: form.direccion.value.trim(),
        dotacion: form.dotacion.value.trim()
    };
    const encargados = form.querySelectorAll('input[name="encargados[]"]:checked');

    document.querySelectorAll('.mensaje-error').forEach(el => {
        el.textContent = "";
        el.style.display = "none";
    });

    document.querySelectorAll('.input-error').forEach(input => {
        input.classList.remove('input-error');
    });

    if (Object.values(campos).every(v => v === "") && encargados.length === 0) {
        Swal.fire('Debe completar los campos vacíos');
        event.preventDefault();
        return false;
    }

    let error = false;

    if (campos.nombre === "") {
        errorValidar('error-nombre', 'Campo obligatorio');
        error = true;
    }

    if (campos.direccion === "") {
        errorValidar('error-direccion', 'Campo obligatorio');
        error = true;
    }

    if (campos.dotacion === "" || parseInt(campos.dotacion) < 0) {
        errorValidar('error-dotacion', 'Ingrese un número válido');
        error = true;
    }

    if (encargados.length === 0) {
        errorValidar('error-encargados', 'Seleccione al menos uno');
        error = true;
    }

    if (error) {
        event.preventDefault();
        return false;
    }

    return true;
}

function errorValidar(id, mensaje) {
    const el = document.getElementById(id);
    if (el) {
        el.textContent = " * " + mensaje;
        el.style.display = "inline";
        el.style.color = "red";

        const campoName = id.replace('error-', '');
        const input = document.getElementsByName(campoName)[0];
        if (input) {
            input.classList.add('input-error');
        }
    }
}