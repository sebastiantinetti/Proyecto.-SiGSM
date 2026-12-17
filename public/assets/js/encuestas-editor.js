const editorEncuesta = document.getElementById('editor-encuesta');
const listaPreguntas = document.getElementById('preguntas-editor');
const plantillaPregunta = document.getElementById('plantilla-pregunta');
let siguientePregunta = listaPreguntas.querySelectorAll('.pregunta-editor').length;

function numerarPreguntas() {
  listaPreguntas.querySelectorAll('.numero-pregunta').forEach(function (numero, indice) {
    numero.textContent = indice + 1;
  });
}

document.getElementById('agregar-pregunta').addEventListener('click', function () {
  if (listaPreguntas.querySelectorAll('.pregunta-editor').length >= 30) {
    alert(editorEncuesta.dataset.limite);
    return;
  }
  listaPreguntas.insertAdjacentHTML('beforeend', plantillaPregunta.innerHTML.replaceAll('__INDICE__', siguientePregunta));
  siguientePregunta++;
  numerarPreguntas();
});

listaPreguntas.addEventListener('change', function (evento) {
  if (evento.target.classList.contains('tipo-pregunta')) {
    const pregunta = evento.target.closest('.pregunta-editor');
    const usaOpciones = evento.target.value === 'Multiple' || evento.target.value === 'Unica';
    pregunta.querySelector('.opciones-pregunta').hidden = !usaOpciones;
  }
});

listaPreguntas.addEventListener('click', function (evento) {
  if (evento.target.classList.contains('quitar-pregunta')) {
    evento.target.closest('.pregunta-editor').remove();
    numerarPreguntas();
  }
});
