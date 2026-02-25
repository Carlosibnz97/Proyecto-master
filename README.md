# Benetfico

Plataforma web solidaria de crowdfunding desarrollada con Symfony 6. Permite crear proyectos benéficos, recibir donaciones a través de Stripe y gestionar una comunidad de usuarios con roles diferenciados.

## Características principales

- **Gestión de proyectos benéficos**: creación, edición y seguimiento de proyectos con barra de progreso.
- **Sistema de donaciones**: integración con la API de Stripe para pagos seguros.
- **Comentarios moderados**: los usuarios pueden comentar en proyectos, con verificación previa.
- **Panel de accesibilidad**: selector de tema (claro, oscuro, alto contraste y daltonismo), fuente para dislexia, regla de lectura, atajos de teclado y detección automática de preferencias del sistema.
- **Panel de administración**: gestión de usuarios, proyectos, donaciones y comentarios con EasyAdmin.
- **Notificaciones por correo**: avisos al creador del proyecto cuando recibe un comentario o donación.
- **Registro y autenticación**: alta de usuarios, inicio de sesión y recuperación de contraseña.

## Requisitos

- PHP 8.1 o superior
- Composer
- Node.js 16+ y npm (o Yarn)
- MySQL / MariaDB (o PostgreSQL)
- Symfony CLI (opcional, pero recomendado)

## Instalación

1. **Clonar el repositorio**

```bash
git clone https://github.com/tu-usuario/benetfico.git
cd benetfico
```

2. **Instalar dependencias de PHP**

```bash
composer install
```

3. **Instalar dependencias de JavaScript**

```bash
npm install
```

4. **Configurar las variables de entorno**

Copia el archivo `.env` como `.env.local` y rellena los valores reales:

```bash
cp .env .env.local
```

Edita `.env.local` con tus datos:

```dotenv
APP_SECRET=tu_clave_secreta_aleatoria
DATABASE_URL="mysql://usuario:contraseña@127.0.0.1:3306/benetfico?serverVersion=10.4.27-MariaDB"
MAILER_DSN=mailgun+smtp://usuario:clave@default?region=EU
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

> **Importante:** nunca subas `.env.local` al repositorio. Ya está excluido en el `.gitignore`.

5. **Crear la base de datos y ejecutar las migraciones**

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

6. **Compilar los assets**

```bash
npx encore dev
```

7. **Arrancar el servidor de desarrollo**

```bash
symfony server:start
```

La aplicación estará disponible en `http://127.0.0.1:8000`.

## Estructura del proyecto

```
benetfico/
├── assets/              # JavaScript, CSS y controladores Stimulus
│   ├── app.js           # Punto de entrada principal
│   ├── bootstrap.js     # Inicialización de Stimulus
│   ├── styles/          # Hojas de estilo (app.css, carousel.css)
│   └── controllers/     # Controladores Stimulus
├── config/              # Configuración de Symfony (rutas, seguridad, servicios…)
├── migrations/          # Migraciones de Doctrine
├── public/              # Archivos públicos (index.php, imágenes, uploads)
├── src/                 # Código PHP
│   ├── Controller/      # Controladores HTTP
│   ├── Entity/          # Entidades de Doctrine (modelos)
│   ├── Form/            # Tipos de formulario
│   └── Repository/      # Repositorios de consultas
├── templates/           # Plantillas Twig
│   ├── base.html.twig   # Layout principal
│   ├── main/            # Vistas de la aplicación
│   ├── login/           # Inicio de sesión
│   └── mail/            # Plantillas de correo
├── .env                 # Variables de entorno (valores de ejemplo)
├── composer.json        # Dependencias PHP
├── package.json         # Dependencias JavaScript
└── webpack.config.js    # Configuración de Webpack Encore
```

## Accesibilidad

La aplicación incluye un panel de accesibilidad completo accesible desde el botón ♿ en la esquina inferior derecha:

| Función | Atajo |
|---|---|
| Abrir/cerrar panel | `Alt + A` |
| Regla de lectura | `Alt + R` |
| Fuente para dislexia | `Alt + D` |
| Tema claro | `Alt + 1` |
| Tema oscuro | `Alt + 2` |
| Alto contraste | `Alt + 3` |
| Deuteranopía | `Alt + 4` |
| Protanopía | `Alt + 5` |
| Tritanopía | `Alt + 6` |

## Tecnologías utilizadas

- **Backend**: Symfony 6.2, Doctrine ORM, EasyAdmin
- **Frontend**: Twig, Webpack Encore, Stimulus
- **Estilos**: CSS con variables personalizadas (modo claro/oscuro incluido)
- **Iconos**: Font Awesome 6
- **Pagos**: Stripe (modo test/producción)
- **Correo**: Symfony Mailer con Mailgun

## Licencia

Proyecto académico. Consulta los términos de uso antes de reutilizar el código.
