# Proyecto SIGSM

**SIGSM (Sistema Informático de Gestión de Servicios Médicos)** es un proyecto de egreso de bachillerato de UTU, creao por el equipo **Ton Software Team** para facilitar el acceso a documentos informativos y encuestas de satisfacción de pacientes del Hospital de Clínicas.

## ¿Qué se puede hacer?

- **Pacientes:** consultar documentos PDF publicados, buscar por categoría o especialización, ver preguntas frecuentes y acceder mediante códigos QR.
- **Administrativos:** iniciar sesión y gestionar documentos, categorías, especializaciones y encuestas; consultar estadísticas de las encuestas.
- **Encuestas:** identificar al paciente mediante la lectura del código de su pulsera, responder encuestas disponibles y evitar respuestas repetidas.
- **Idioma y diseño:** interfaz en español e inglés, adaptable a computadoras y celulares.

## Tecnologías

PHP, MySQL/MariaDB, HTML5, CSS3, JavaScript y Bootstrap 5.3.

## Instalación con XAMPP

1. Descargar el proyecto y colocar la carpeta `sigsm` en `C:\xampp\htdocs\sigsm`.
2. Abrir XAMPP e iniciar **Apache** y **MySQL**.
3. Entrar a `http://localhost/phpmyadmin`, elegir **Importar** y seleccionar `sql/hospital.sql` dentro del proyecto. El archivo crea la base `hospital` con datos de prueba.
4. Abrir **`http://localhost/sigsm/public/index.php`**.

**Importante:** `hospital.sql` elimina y vuelve a crear la base `hospital`. Usarlo solamente en una instalación nueva o después de guardar un respaldo. La conexión está preparada para el XAMPP habitual (`root`, sin contraseña); si la configuración de MySQL es distinta, cambiarla en `config/db.php`.

## Acceso administrativo

Desde el pie de página, seleccionar **Acceso administrativo**, o entrar directamente a `http://localhost/sigsm/public/login.php`.

Estas son las tres cuentas de prueba incluidas en la base de datos:

| Cargo | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@hc.edu.uy` | `Admin2026*` |
| Secretaria | `secretaria@hc.edu.uy` | `Secretaria2026*` |
| Jefe de sector | `jefe@hc.edu.uy` | `Jefe2026*` |

Las tres cuentas acceden al **mismo panel administrativo**. Desde allí se pueden crear, editar, publicar o archivar documentos y encuestas, gestionar categorías y especializaciones, y consultar estadísticas. Para probar documentos, entrar a **Documentos**; para crear o publicar una encuesta, entrar a **Encuestas**.

## Cómo probar la parte de pacientes

**Documentos:** desde el inicio, abrir **Documentos**, seleccionar uno publicado y usar la opción para ver su PDF. El proyecto incluye PDF ficticios preparados para la demostración escolar.

**Encuestas:** abrir `http://localhost/sigsm/public/encuestas.php`. La opción normal es **Escanear pulsera**, que solicita permiso para usar la cámara y leer el código de barras.

Para probar encuestas **sin escanear** en esta computadora:

1. Entrar a `C:\xampp\htdocs\sigsm\config`.
2. Copiar `encuestas.local.ejemplo.php` y nombrar la copia `encuestas.local.php` (conservar el archivo de ejemplo).
3. Actualizar `http://localhost/sigsm/public/encuestas.php` y pulsar **Acceso de prueba**.
4. Elegir una encuesta disponible, responderla y enviarla. Para ver los resultados, ingresar como administrativo y abrir las **Estadísticas** de esa encuesta.

Este acceso utiliza un paciente ficticio de la base y **solo se habilita desde `localhost`**. Si una encuesta no aparece, comprobar en el panel que esté publicada y que el paciente de prueba no la haya respondido antes.

**Nota sobre los QR:** un código que apunta a `localhost` no se puede abrir desde otro dispositivo, porque `localhost` se refiere al propio dispositivo. Para probarlo desde un celular se necesita una dirección del servidor accesible desde ese celular.

## Sobre el proyecto

Es una demostración educativa, no un sistema oficial del hospital. Los documentos y los datos de prueba son ficticios.
