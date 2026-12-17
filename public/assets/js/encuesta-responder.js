const formularioEncuesta = document.getElementById('responder-encuesta');
const gruposMultiples = formularioEncuesta.querySelectorAll('[data-multiple-obligatoria]');

function comprobarSelecciones() {
  gruposMultiples.forEach(function (grupo) {
    const primeraOpcion = grupo.querySelector('input');
    const haySeleccion = grupo.querySelector('input:checked') !== null;
    primeraOpcion.setCustomValidity(haySeleccion ? '' : formularioEncuesta.dataset.errorMultiple);
  });
}

formularioEncuesta.addEventListener('change', comprobarSelecciones);
formularioEncuesta.addEventListener('submit', function (evento) {
  comprobarSelecciones();
  if (!formularioEncuesta.reportValidity()) {
    evento.preventDefault();
  }
});
