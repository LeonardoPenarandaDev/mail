# Sistema de Información para la Gestión de Correspondencia Entrante y Saliente

Aplicación web para ayudar a gestionar el archivo de cartas entrantes, cartas salientes, disposiciones, tipos de carta, usuarios e informes de correspondencia.

## 📑 Índice

- [Antecedentes](#-antecedentes)
- [Funcionalidades principales](#-funcionalidades-principales)
- [Permisos de acceso](#-permisos-de-acceso)
- [Tecnologías](#tecnologias)
- [Estructura del proyecto](#-estructura-del-proyecto)
- [Requisitos](#requisitos)
- [Instalación y ejecución de la aplicación](#instalación-y-ejecución-de-la-aplicación)
- [Envío de emails](#envío-de-emails)
- [Base de datos](#base-de-datos)
- [Pruebas](#pruebas)
- [Capturas de la aplicación](#capturas-de-la-aplicación)


## 🎯 Antecedentes

La gestión manual de la correspondencia puede hacer que el registro, el archivo, la búsqueda de cartas, el envío de disposiciones y la elaboración de informes sean poco eficientes. Esta aplicación se creó para centralizar el proceso de gestión de la correspondencia en un único sistema web, de modo que los datos sean más fáciles de buscar y la documentación esté mejor organizada.

## ✨ Funcionalidades principales

Según las rutas, controladores, modelos y páginas disponibles en el código:

- **Autenticación de usuarios** — página de inicio de sesión y mecanismo de autenticación de Laravel.
- **Panel (dashboard)** — página de resumen de la aplicación tras iniciar sesión.
- **Gestión de cartas entrantes** — ver el listado, añadir, ver el detalle/abrir el archivo, editar y eliminar cartas entrantes.
- **Gestión de cartas salientes** — ver el listado, añadir cartas salientes (incluido un formulario de carta saliente externa), ver el detalle/abrir el archivo, editar y eliminar datos.
- **Confirmación de cartas salientes** — flujo de aprobación o rechazo de cartas salientes mediante la ruta de confirmación.
- **Disposiciones** — ver, añadir, ver el detalle, editar y eliminar disposiciones de cartas entrantes.
- **Tipos de carta** — gestión de los tipos de carta.
- **Usuarios** — gestión de cuentas de usuario por parte de los niveles autorizados.
- **Informes por rango de fechas** — informes de cartas entrantes, salientes y disposiciones, incluida una página de impresión.
- **Archivos de cartas** — la aplicación permite abrir los archivos de carta subidos.
- **Correo electrónico** — Secretaría puede redactar y enviar emails desde el panel (con CC y archivos adjuntos), enviar una carta saliente por email con su PDF y consultar el historial de envíos. Ver [Envío de emails](#envío-de-emails).

La disponibilidad de ciertos menús o acciones puede depender del nivel de la cuenta en uso.

## 🔐 Permisos de acceso

La columna `level` de la tabla `users` define los siguientes valores:

| Valor de `level` en la base de datos | Rol |
|---|---|
| `tatausaha` | Secretaría / administración de correspondencia; el código restringe la gestión de tipos de carta y de usuarios a este nivel. |
| `kepsek` | Director/a del centro. |
| `kurikulum` | Área de currículo. |
| `kesiswaan` | Área de asuntos estudiantiles. |
| `humas` | Área de relaciones públicas. |
| `sarpras` | Área de instalaciones e infraestructura. |
| `guru` | Docente. |

Las restricciones de acceso en las rutas usan los middleware `auth` y `level`. Para conocer los permisos que realmente se aplican en cada página, revisa las vistas y controladores correspondientes antes de modificar la configuración de roles.

<a id="tecnologias"></a>
## 🛠️ Tecnologías

| Tecnología | Uso |
|---|---|
| PHP `^8.1` | Lenguaje del lado del servidor; según el requisito de `composer.json`. |
| Laravel `^10.10` | Framework de la aplicación web. |
| MySQL | Base de datos configurable mediante `.env`; la conexión por defecto en la configuración de Laravel es MySQL. |
| Blade | Plantillas de vistas de Laravel (`resources/views`). |
| Bootstrap `^5.2.3` | Componentes y estilos de la interfaz, como dependencia de frontend. |
| AdminLTE | Recursos de la plantilla del panel incluidos en el directorio `public/Adminlte`. |
| DataTables | Tablas interactivas; la dependencia `datatables.net-dt` figura en `package.json`. |
| Vite, npm | Gestión y compilación de los recursos de frontend. |
| DomPDF | Dependencia para generar documentos PDF. |

## 📂 Estructura del proyecto

```text
surat-masuk-keluar-app/
├── app/
│   ├── Http/Controllers/       # Lógica de cartas, disposiciones, informes y usuarios
│   ├── Http/Middleware/        # Middleware de autenticación y nivel de usuario
│   └── Models/                 # Modelos Eloquent
├── database/
│   ├── migrations/             # Esquema de las tablas
│   └── seeders/                # Seeders de la base de datos
├── public/
│   └── Adminlte/               # Recursos de la plantilla del panel
├── storage/app/cartas/         # PDF de las cartas (privados, solo con sesión iniciada)
├── resources/views/            # Plantillas Blade
├── routes/web.php              # Rutas de la aplicación web
├── composer.json               # Dependencias de PHP
├── package.json                # Dependencias de frontend
└── vite.config.js              # Configuración de Vite
```

## Requisitos

Asegúrate de que tu equipo de desarrollo tenga:

- PHP **8.1 o superior compatible con Laravel 10**, con las extensiones de PHP que requiere Laravel y el driver PDO de MySQL.
- Composer.
- MySQL o un MariaDB compatible.
- Node.js y npm.
- Git (opcional, para clonar el repositorio).

## Instalación y ejecución de la aplicación

### 1. Obtener el código del proyecto

Clona el repositorio de GitHub o extrae el archivo del proyecto en tu carpeta de trabajo y entra en el directorio que contiene `artisan` y `composer.json`.

```bash
cd surat-masuk-keluar-app
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

Si los directorios `vendor/` o `node_modules/` no vienen en el repositorio, los comandos anteriores instalarán las dependencias a partir de los archivos de manifiesto.

### 3. Preparar la configuración del entorno

Crea el archivo `.env` a partir del ejemplo:

```bash
cp .env.example .env
```

En el Símbolo del sistema de Windows, si `cp` no está disponible:

```bat
copy .env.example .env
```

Genera la clave de la aplicación:

```bash
php artisan key:generate
```

### 4. Preparar la base de datos

Crea una base de datos vacía en MySQL y ajusta las siguientes variables del `.env` a tu configuración local:

```dotenv
APP_NAME="Sistema de Correspondencia"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_base_de_datos
DB_USERNAME=usuario_de_la_base_de_datos
DB_PASSWORD=contraseña_de_la_base_de_datos
```

No copies credenciales de otro equipo. Usa el nombre de base de datos, el usuario y la contraseña de tu propio entorno local.

Después ejecuta las migraciones:

```bash
php artisan migrate
```

El seeder por defecto `DatabaseSeeder` no crea cuentas de usuario. Crea la primera cuenta de Secretaría (`tatausaha`), que es la que gestiona usuarios y tipos de carta, con Tinker:

```bash
php artisan tinker --execute="App\Models\User::create(['name' => 'Administrador', 'username' => 'admin', 'password' => bcrypt('cambia-esta-contraseña'), 'level' => 'tatausaha']);"
```

Con esa cuenta puedes crear el resto de usuarios desde **Gestión de usuarios**. Los niveles admitidos en la columna `level` son `tatausaha`, `kepsek`, `kurikulum`, `kesiswaan`, `humas`, `sarpras` y `guru`.

### 5. Compilar los recursos de frontend

Para desarrollo:

```bash
npm run dev
```

Para compilar los recursos:

```bash
npm run build
```

### 6. Iniciar el servidor local

```bash
php artisan serve
```

Abre en el navegador la dirección que muestra Laravel, normalmente `http://127.0.0.1:8000`.

> Los pasos de instalación anteriores son una guía para entornos de desarrollo. Una instalación desde cero aún no se ha verificado en un entorno limpio. Si aparecen errores, revisa la configuración de PHP, las extensiones, el orden de las migraciones, los permisos de carpetas y la configuración de la base de datos.

## Envío de emails

Desde **Correo electrónico** (menú lateral, solo Secretaría) se redactan y envían emails, y desde cualquier carta saliente se puede usar **Enviar por email**, que prepara el asunto y adjunta el PDF de la carta. Cada envío queda en el historial con su estado (*Enviado* o *Error*); si falla, el detalle muestra el motivo. Los archivos adjuntos se guardan en `storage/app/correos` (fuera de `public/`) y solo se descargan desde el historial.

Por defecto, `.env.example` no envía nada real. Para desarrollo puedes usar `MAIL_MAILER=log`: los emails se escriben en `storage/logs/laravel.log` en lugar de enviarse. Para enviarlos de verdad, configura el servidor SMTP de tu proveedor en `.env`, por ejemplo:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-cuenta@gmail.com
MAIL_PASSWORD=contraseña-de-aplicación
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="tu-cuenta@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Con Gmail u Outlook hay que usar una *contraseña de aplicación*, no la contraseña normal de la cuenta. Después de cambiar `.env`, ejecuta `php artisan config:clear`.

## Base de datos

Las migraciones del proyecto definen las siguientes tablas principales:

- `users` — cuentas: nombre, nombre de usuario, contraseña y nivel de acceso.
- `types` — tipos de carta.
- `incomingmails` — información de cartas entrantes: fecha, origen, asunto, archivo, contenido, remitente y estado de lectura.
- `outgoingmails` — información de cartas salientes: destino, fecha, archivo, contenido, remitente y estado del proceso de la carta.
- `dispositions` — relación con la carta entrante, destinatario de la disposición, contenido de la disposición y estado de lectura.
- `emails` — historial de emails enviados desde el panel: destinatarios, CC, asunto, mensaje, adjuntos, carta saliente relacionada, quién lo envió, estado y error.

Laravel también incluye migraciones de soporte para autenticación y sistema, como restablecimiento de contraseñas, trabajos fallidos (failed jobs) y tokens de acceso personal.

## Pruebas

El documento de investigación del proyecto describe el uso de pruebas de **Caja Negra (Black Box)**, **Caja Blanca (White Box)** y **System Usability Scale (SUS)**. Resultados reportados en la investigación:

- Caja Blanca: Complejidad Ciclomática = 23, Regiones = 23 y Caminos Independientes = 23.
- SUS: puntuación de 85 con 5 participantes; la investigación lo clasifica como *Acceptable*, Grado B y *Excellent*.

Estas cifras son los resultados reportados en el documento de investigación, no pruebas repetidas al redactar este README.

Para ejecutar las pruebas automáticas de Laravel disponibles, usa:

```bash
php artisan test
```

Los resultados reales dependen de la configuración y de las pruebas existentes en el proyecto.


## Capturas de la aplicación

### Inicio de sesión
![Página de inicio de sesión](docs/login.png)

### Panel
![Panel de la aplicación](docs/dashboard.png)

### Gestión de cartas entrantes
![Página de cartas entrantes](docs/suratmasuk.png)

### Gestión de cartas salientes
![Página de cartas salientes](docs/suratkeluar.png)

### Disposiciones
![Página de disposiciones](docs/disposisi.png)

### Añadir carta
![Página para añadir carta](docs/tambahsurat.png)

### Detalle de la carta
![Página de detalle de la carta](docs/detailsurat.png)

### Editar carta
![Página para editar carta](docs/editsurat.png)

### Gestión de tipos de carta
![Página de tipos de carta](docs/tipesurat.png)

### Gestión de usuarios
![Página de gestión de usuarios](docs/manajemenuser.png)

### Informes de correspondencia
![Informe de correspondencia](docs/laporansurat.png)

### Resultado del informe
![Resultado del informe de correspondencia](docs/hasillaporan.png)
