// Frontend: captura eventos, envía FormData con fetch y muestra SweetAlert2.
const form = document.getElementById('formProducto');
const tabla = document.getElementById('tablaProductos');
const campos = ['Codigo', 'Producto', 'Precio', 'Cantidad'];

/** Envía una petición POST a registrar.php y devuelve el JSON. */
async function enviar(formData) {
    const response = await fetch('registrar.php', { method: 'POST', body: formData });
    // Los errores 400/500 también devuelven JSON, así que no se descarta por response.ok
    return await response.json();
}

/** Escapa HTML para evitar inyección al pintar la tabla. */
function esc(t) {
    return String(t).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

/** Muestra un alert de Bootstrap (tipo: danger, success, warning...). */
function alertaBootstrap(mensaje, tipo = 'danger') {
    document.getElementById('alertaForm').innerHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${esc(mensaje)}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>`;
}

/** Limpia los mensajes de error de los campos. */
function limpiarErrores() {
    document.getElementById('alertaForm').innerHTML = '';
    campos.forEach(c => document.getElementById(c).classList.remove('is-invalid'));
}

/** Muestra errores por campo (validación servidor o cliente). */
function mostrarErrores(errors) {
    limpiarErrores();
    Object.entries(errors || {}).forEach(([campo, msg]) => {
        const input = document.getElementById(campo);
        if (input) {
            input.classList.add('is-invalid');
            input.nextElementSibling.textContent = msg;
        }
    });
}

/** Validación del lado del cliente. */
function validarCliente(accion) {
    const errors = {};
    const min = accion === 'Guardar' ? 1 : 0;
    if (!form.Codigo.value.trim()) errors.Codigo = 'El código es obligatorio.';
    if (!form.Producto.value.trim()) errors.Producto = 'El producto es obligatorio.';
    if (form.Precio.value === '' || isNaN(form.Precio.value) || Number(form.Precio.value) < 0)
        errors.Precio = 'Ingrese un precio válido (>= 0).';
    if (form.Cantidad.value === '' || !Number.isInteger(Number(form.Cantidad.value)) || Number(form.Cantidad.value) < min)
        errors.Cantidad = `Ingrese una cantidad entera (mínimo ${min}).`;
    return errors;
}

/** Pasa el formulario a modo Guardar o Modificar. */
function modoFormulario(modo) {
    document.getElementById('Accion').value = modo;
    const editando = modo === 'Modificar';
    document.getElementById('btnGuardar').textContent = editando ? 'Actualizar' : 'Registrar';
    document.getElementById('btnCancelar').classList.toggle('d-none', !editando);
    // Regla de negocio: min=1 al registrar, min=0 al modificar (producto agotado)
    document.getElementById('Cantidad').min = editando ? 0 : 1;
}

function resetFormulario() {
    form.reset();
    document.getElementById('id').value = '';
    limpiarErrores();
    modoFormulario('Guardar');
}

/** Carga la tabla (Listar o Buscar). */
async function ListarProductos(texto = '') {
    const fd = new FormData();
    fd.append('Accion', texto ? 'Buscar' : 'Listar');
    fd.append('Texto', texto);
    try {
        const res = await enviar(fd);
        if (!res.success) throw new Error(res.message);
        if (res.data.length === 0) {
            tabla.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Sin resultados</td></tr>';
            return;
        }
        tabla.innerHTML = res.data.map(p => `
            <tr>
                <td>${esc(p.id)}</td>
                <td>${esc(p.codigo)}</td>
                <td>${esc(p.producto)}</td>
                <td>${Number(p.precio).toFixed(2)}</td>
                <td>${esc(p.cantidad)}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-warning" data-accion="editar" data-id="${esc(p.id)}"
                        data-codigo="${esc(p.codigo)}" data-producto="${esc(p.producto)}"
                        data-precio="${esc(p.precio)}" data-cantidad="${esc(p.cantidad)}">Editar</button>
                    <button class="btn btn-sm btn-danger" data-accion="eliminar" data-id="${esc(p.id)}">Eliminar</button>
                </td>
            </tr>`).join('');
    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Error', text: e.message });
    }
}

/** Guardar / Modificar según el valor de Accion. */
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const accion = document.getElementById('Accion').value;

    const errores = validarCliente(accion);
    if (Object.keys(errores).length) {
        mostrarErrores(errores);
        alertaBootstrap('Revise los campos marcados: ' + Object.values(errores).join(' '));
        Swal.fire({ icon: 'warning', title: 'Revise el formulario', text: 'Hay campos inválidos.' });
        return;
    }
    limpiarErrores();

    try {
        const res = await enviar(new FormData(form));
        switch (res.accion) {
            case 'Guardar':
            case 'Modificar':
                if (res.success) {
                    await Swal.fire({ icon: 'success', title: res.message, timer: 1800, showConfirmButton: false });
                    resetFormulario();
                    ListarProductos();
                } else {
                    mostrarErrores(res.errors);
                    alertaBootstrap(res.message + ': ' + Object.values(res.errors || {}).join(' '));
                    Swal.fire({ icon: 'error', title: res.message, text: Object.values(res.errors || {}).join(' ') });
                }
                break;
            default:
                Swal.fire({ icon: 'error', title: 'Acción desconocida', text: res.message });
        }
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error de comunicación', text: 'La respuesta del servidor no es JSON válido. Revise la consola.' });
        console.error(err);
    }
});

/** Botones de la tabla: editar / eliminar. */
tabla.addEventListener('click', async (e) => {
    const btn = e.target.closest('button');
    if (!btn) return;

    switch (btn.dataset.accion) {
        case 'editar':
            document.getElementById('id').value = btn.dataset.id;
            form.Codigo.value = btn.dataset.codigo;
            form.Producto.value = btn.dataset.producto;
            form.Precio.value = btn.dataset.precio;
            form.Cantidad.value = btn.dataset.cantidad;
            limpiarErrores();
            modoFormulario('Modificar');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            break;

        case 'eliminar': {
            const ok = await Swal.fire({
                icon: 'question', title: '¿Eliminar producto?', showCancelButton: true,
                confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar'
            });
            if (!ok.isConfirmed) return;
            const fd = new FormData();
            fd.append('Accion', 'Eliminar');
            fd.append('id', btn.dataset.id);
            try {
                const res = await enviar(fd);
                Swal.fire({ icon: res.success ? 'success' : 'error', title: res.message, timer: 1800, showConfirmButton: false });
                if (res.success) ListarProductos();
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Error de comunicación' });
            }
            break;
        }
    }
});

document.getElementById('btnCancelar').addEventListener('click', resetFormulario);
document.getElementById('btnBuscar').addEventListener('click', () => ListarProductos(document.getElementById('txtBuscar').value.trim()));
document.getElementById('txtBuscar').addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); ListarProductos(e.target.value.trim()); } });
document.getElementById('btnLimpiar').addEventListener('click', () => { document.getElementById('txtBuscar').value = ''; ListarProductos(); });

// Carga inicial
ListarProductos();
