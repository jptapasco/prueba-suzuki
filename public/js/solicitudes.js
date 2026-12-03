const API_URL = '/api/solicitudes';

const formulario = document.getElementById('formulario-solicitud');
const botonRegistrar = document.getElementById('boton-registrar');
const filtroEstado = document.getElementById('filtro-estado');
const cuerpoTabla = document.getElementById('cuerpo-tabla');
const mensaje = document.getElementById('mensaje');

const formatoFecha = new Intl.DateTimeFormat('es-CO', { dateStyle: 'medium', timeStyle: 'short' });

async function peticion(url, opciones = {}) {
    const respuesta = await fetch(url, {
        ...opciones,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
    });

    const datos = await respuesta.json().catch(() => ({}));

    if (!respuesta.ok) {
        const error = new Error(datos.message ?? 'Ocurrió un error inesperado.');
        error.estado = respuesta.status;
        error.errores = datos.errors ?? {};
        throw error;
    }

    return datos;
}

function mostrarMensaje(texto, tipo) {
    mensaje.textContent = texto;
    mensaje.className = `mensaje mensaje-${tipo}`;
    mensaje.hidden = false;
}

function limpiarErrores() {
    document.querySelectorAll('[data-error]').forEach((elemento) => {
        elemento.textContent = '';
    });
}

function mostrarErroresDeCampos(errores) {
    Object.entries(errores).forEach(([campo, mensajes]) => {
        const elemento = document.querySelector(`[data-error="${campo}"]`);

        if (elemento) {
            elemento.textContent = mensajes[0];
        }
    });
}

function crearCelda(contenido) {
    const celda = document.createElement('td');
    celda.textContent = contenido;
    return celda;
}

function crearFila(solicitud) {
    const fila = document.createElement('tr');

    const celdaAsunto = document.createElement('td');
    const asunto = document.createElement('strong');
    asunto.textContent = solicitud.asunto;
    const descripcion = document.createElement('p');
    descripcion.className = 'descripcion';
    descripcion.textContent = solicitud.descripcion;
    celdaAsunto.append(asunto, descripcion);

    const celdaEstado = document.createElement('td');
    const etiqueta = document.createElement('span');
    etiqueta.className = `etiqueta etiqueta-${solicitud.estado.toLowerCase().replaceAll(' ', '-')}`;
    etiqueta.textContent = solicitud.estado;
    celdaEstado.append(etiqueta);

    const celdaAccion = document.createElement('td');
    if (solicitud.estado_siguiente) {
        const boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'boton-secundario';
        boton.textContent = `Pasar a ${solicitud.estado_siguiente}`;
        boton.dataset.id = solicitud.id;
        boton.dataset.estado = solicitud.estado_siguiente;
        celdaAccion.append(boton);
    } else {
        celdaAccion.textContent = 'Sin acciones';
    }

    fila.append(
        crearCelda(solicitud.id),
        celdaAsunto,
        crearCelda(solicitud.categoria),
        crearCelda(solicitud.prioridad),
        celdaEstado,
        crearCelda(formatoFecha.format(new Date(solicitud.fecha_creacion))),
        celdaAccion,
    );

    return fila;
}

function mostrarTablaVacia() {
    const fila = document.createElement('tr');
    const celda = crearCelda('No hay solicitudes para mostrar.');
    celda.colSpan = 7;
    fila.append(celda);
    cuerpoTabla.replaceChildren(fila);
}

async function cargarSolicitudes() {
    const url = filtroEstado.value
        ? `${API_URL}?${new URLSearchParams({ estado: filtroEstado.value })}`
        : API_URL;

    try {
        const solicitudes = await peticion(url);

        if (solicitudes.length === 0) {
            mostrarTablaVacia();
            return;
        }

        cuerpoTabla.replaceChildren(...solicitudes.map(crearFila));
    } catch (error) {
        mostrarMensaje(error.message, 'error');
    }
}

async function registrarSolicitud(evento) {
    evento.preventDefault();
    limpiarErrores();
    botonRegistrar.disabled = true;

    const datos = Object.fromEntries(new FormData(formulario));

    try {
        const solicitud = await peticion(API_URL, {
            method: 'POST',
            body: JSON.stringify(datos),
        });

        formulario.reset();
        mostrarMensaje(`Solicitud #${solicitud.id} registrada correctamente.`, 'exito');
        await cargarSolicitudes();
    } catch (error) {
        if (error.estado === 422) {
            mostrarErroresDeCampos(error.errores);
            mostrarMensaje('Revise los campos marcados.', 'error');
            return;
        }

        mostrarMensaje(error.message, 'error');
    } finally {
        botonRegistrar.disabled = false;
    }
}

async function cambiarEstado(evento) {
    const boton = evento.target.closest('button[data-id]');

    if (!boton) {
        return;
    }

    boton.disabled = true;

    try {
        const solicitud = await peticion(`${API_URL}/${boton.dataset.id}/estado`, {
            method: 'PATCH',
            body: JSON.stringify({ estado: boton.dataset.estado }),
        });

        mostrarMensaje(`Solicitud #${solicitud.id} actualizada a "${solicitud.estado}".`, 'exito');
    } catch (error) {
        mostrarMensaje(error.message, 'error');
    } finally {
        await cargarSolicitudes();
    }
}

formulario.addEventListener('submit', registrarSolicitud);
filtroEstado.addEventListener('change', cargarSolicitudes);
cuerpoTabla.addEventListener('click', cambiarEstado);

cargarSolicitudes();