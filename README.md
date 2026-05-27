Laboratorio: Seguridad en PHP con OpenSSL (UTP)
Este proyecto corresponde a la asignación práctica de la asignatura Desarrollo de Software VII de la Facultad de Ingeniería de Sistemas Computacionales (FISC) en la Universidad Tecnológica de Panamá.

Implementa un sistema interactivo enfocado en la confidencialidad de la información a través del cifrado y descifrado simétrico utilizando la extensión nativa OpenSSL en PHP, acoplado a la gestión automatizada de dependencias mediante Composer.

🚀 Arquitectura y Estructura del Proyecto

A diferencia de las arquitecturas estructuradas tradicionalmente en directorios aislados como /src, este proyecto implementa el estándar de carga automática PSR-4 mapeando el Namespace raíz directamente sobre el directorio principal del laboratorio, lo que optimiza la visibilidad académica y modularidad de los scripts lógicos del sistema.

Plaintext
laboratorio_openssl/
├── vendor/                # Componentes lógicos y autoloader de Composer (Ignorado en Git)
├── src/
│   ├── encriptacion.php   # Formulario interactivo y core criptográfico (AES-128-CBC)
│   └── estilos.css        # Hoja de estilos global (Paleta de la UTP)
├── .gitignore             # Exclusión de archivos locales de dependencias
├── composer.json          # Archivo de manifiesto y mapeo lógico de Namespaces
└── README.md              # Documentación técnica del repositorio
🛠️ Requisitos e Instalación

Para desplegar y ejecutar este entorno de pruebas local en tu servidor Apache (XAMPP), sigue estos pasos esenciales:

Activar la extensión OpenSSL en PHP

Abre el panel de control de XAMPP.

En la línea de Apache, haz clic en el botón Config -> PHP (php.ini).

Busca la línea ;extension=openssl mediante el buscador de texto y remueve el punto y coma (;) inicial para habilitar la librería nativa:

Ini, TOML
extension=openssl
Guarda los cambios del archivo y reinicia el servicio de Apache desde el panel de XAMPP.

Sincronizar el Autoloader de Composer

Instala el mapeo lógico y la estructura local abriendo tu terminal en la raíz del proyecto y ejecutando:

Bash
composer dump-autoload
💻 Flujo de Ejecución Criptográfica

El script principal encriptacion.php intercepta los datos a través del método HTTP POST y ejecuta de manera secuencial los siguientes mecanismos criptográficos:

Normalización del bloque de clave: El algoritmo estándar de cifrado AES-128-CBC requiere de llaves simétricas estrictas de 16 bytes (128 bits). El sistema valida, trunca o añade un padding de bytes nulos (\0) según la longitud introducida por el usuario para garantizar la estabilidad del motor.

Generación de Entropía: Se genera un Vector de Inicialización (IV) único, dinámico e impredecible por cada petición a través de funciones que consumen entropía directa del sistema operativo.

Ofuscación y Transporte: El flujo binario resultante del cifrado es codificado en formato Base64 para permitir su manipulación y transporte seguro en cadenas de texto estándar para protocolos de red.

👨‍💻 Desarrollado por

Estudiante: Carlos Roseman

Carrera: Licenciatura en Desarrollo de Software (FISC)

Institución: Universidad Tecnológica de Panamá
