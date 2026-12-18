'use strict';

const tripulacion = document.querySelector('[data-tripulacion]');

if (tripulacion) {
    const filas = tripulacion.querySelector('[data-filas]');
    const plantilla = tripulacion.querySelector('[data-fila]');
    const botonAnadir = tripulacion.querySelector('[data-anadir]');
    const participaciones = JSON.parse(
        tripulacion.querySelector('[data-participaciones]').textContent
    );
    let indice = 0;

    function actualizarBotones() {
        const unicaFila = filas.children.length === 1;
        filas.querySelectorAll('[data-quitar]').forEach((boton) => {
            boton.disabled = unicaFila;
        });
    }

    function anadirFila(participacion = {}, enfocar = false) {
        const copia = plantilla.content.cloneNode(true);
        const selector = copia.querySelector('select');
        const cometido = copia.querySelector('input');
        const botonQuitar = copia.querySelector('[data-quitar]');

        copia.querySelectorAll('[data-campo]').forEach((campo) => {
            campo.name = 'tripulacion[' + indice + '][' + campo.dataset.campo + ']';
        });
        indice++;
        selector.value = participacion.personaje_id || '';
        cometido.value = participacion.cometido || '';

        botonQuitar.addEventListener('click', () => {
            botonQuitar.parentElement.remove();
            actualizarBotones();
            botonAnadir.focus();
        });

        filas.append(copia);
        actualizarBotones();
        if (enfocar) {
            selector.focus();
        }
    }

    botonAnadir.addEventListener('click', () => anadirFila(true));
    if (participaciones.length === 0) {
        anadirFila();
    } else {
        participaciones.forEach((participacion) => anadirFila(participacion));
    }
}
