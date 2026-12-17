const textosEscaner = JSON.parse(document.getElementById('textos-escaner').textContent);
const botonIniciar = document.getElementById('iniciar-escaner');
const botonDetener = document.getElementById('detener-escaner');
const zonaCamara = document.getElementById('camara-pulsera');
const mensajeEscaner = document.getElementById('mensaje-escaner');
const selectorCamara = document.getElementById('camara-elegida');
let escanerActivo = false;
let preparandoCamara = false;
let codigoAnterior = '';
let paginaEscanerActiva = true;

function detenerEscaner() {
  if (escanerActivo) {
    Quagga.stop();
  }
  escanerActivo = false;
  zonaCamara.hidden = true;
  botonDetener.hidden = true;
  botonIniciar.disabled = false;
  mensajeEscaner.textContent = '';
}

function cargarCamaras() {
  navigator.mediaDevices.enumerateDevices().then(function (dispositivos) {
    if (selectorCamara.options.length > 1) {
      return;
    }
    dispositivos.forEach(function (dispositivo) {
      if (dispositivo.kind === 'videoinput') {
        const opcion = document.createElement('option');
        opcion.value = dispositivo.deviceId;
        opcion.textContent = dispositivo.label || textosEscaner.camara + ' ' + selectorCamara.options.length;
        selectorCamara.appendChild(opcion);
      }
    });
    document.getElementById('selector-camara').hidden = false;
  }).catch(function () {
    document.getElementById('selector-camara').hidden = true;
  });
}

function iniciarEscaner() {
  if (preparandoCamara || escanerActivo) {
    return;
  }
  if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
    mensajeEscaner.textContent = textosEscaner.segura;
    return;
  }
  if (typeof Quagga === 'undefined') {
    mensajeEscaner.textContent = textosEscaner.biblioteca;
    return;
  }
  preparandoCamara = true;
  botonIniciar.disabled = true;
  selectorCamara.disabled = true;
  zonaCamara.hidden = false;
  mensajeEscaner.textContent = textosEscaner.preparando;
  codigoAnterior = '';
  const condiciones = { width: { ideal: 1280 }, height: { ideal: 720 } };
  if (selectorCamara.value === '') {
    condiciones.facingMode = 'environment';
  } else {
    condiciones.deviceId = { exact: selectorCamara.value };
  }
  Quagga.init({
    inputStream: { type: 'LiveStream', target: zonaCamara, constraints: condiciones },
    decoder: { readers: ['code_128_reader', 'code_39_reader', 'ean_8_reader'] },
    locate: true,
    numOfWorkers: 0,
    frequency: 10
  }, function (error) {
    preparandoCamara = false;
    selectorCamara.disabled = false;
    if (error) {
      detenerEscaner();
      mensajeEscaner.textContent = textosEscaner.permiso;
      if (error.name === 'NotFoundError') {
        mensajeEscaner.textContent = textosEscaner.ausente;
      }
      return;
    }
    if (!paginaEscanerActiva) {
      Quagga.stop();
      return;
    }
    escanerActivo = true;
    Quagga.start();
    botonDetener.hidden = false;
    mensajeEscaner.textContent = textosEscaner.lista;
    cargarCamaras();
  });
}

if (typeof Quagga !== 'undefined') {
  Quagga.onDetected(function (resultado) {
    if (!escanerActivo || !resultado.codeResult) {
      return;
    }
    const codigo = resultado.codeResult.code.replace(/[.\-\s]/g, '');
    if (!/^[0-9]{7,8}$/.test(codigo)) {
      return;
    }
    if (codigo !== codigoAnterior) {
      codigoAnterior = codigo;
      return;
    }
    detenerEscaner();
    mensajeEscaner.textContent = textosEscaner.leyendo;
    document.getElementById('cedula-escaneada').value = codigo;
    document.getElementById('formulario-escaner').submit();
  });
}

botonIniciar.addEventListener('click', iniciarEscaner);
botonDetener.addEventListener('click', detenerEscaner);
selectorCamara.addEventListener('change', function () {
  detenerEscaner();
  iniciarEscaner();
});
window.addEventListener('pagehide', function () {
  paginaEscanerActiva = false;
  detenerEscaner();
});
window.addEventListener('pageshow', function () {
  paginaEscanerActiva = true;
});
