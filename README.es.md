# CRUD Product Manager

Aplicacion web construida con Laravel 12 para la gestion de productos. Crear, leer, actualizar y eliminar productos con una interfaz limpia basada en Bootstrap 5. Soporta bases de datos SQLite y MySQL.

[Read in English](README.md)

---

## Caracteristicas

- CRUD completo de productos (nombre, precio, descripcion)
- Validacion en el servidor con mensajes de error
- Mensajes flash de exito despues de cada operacion
- Actualizacion inline mediante modales de Bootstrap
- Interfaz responsiva con Bootstrap 5
- Soporte para SQLite y MySQL (configurable via `.env`)
- Compilacion de assets con Vite

## Requisitos

- PHP >= 8.2
- [Composer](https://getcomposer.org/)
- Node.js y npm
- SQLite (por defecto, sin configuracion adicional) **o** MySQL 8.0+ (opcional)

## Instalacion

### 1. Clonar el repositorio

```bash
git clone <repository-url> crud-product-manager
cd crud-product-manager
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Configuracion del entorno

Copiar el archivo de entorno de ejemplo:

```bash
copy .env.example .env
```

Abrir `.env` y configurar la base de datos:

**Opcion A -- SQLite (la mas sencilla)**

```
DB_CONNECTION=sqlite
```

SQLite no requiere un servidor externo. El archivo de base de datos se crea automaticamente en `database/database.sqlite` al ejecutar las migraciones.

**Opcion B -- MySQL**

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud
DB_USERNAME=root
DB_PASSWORD=
```

Asegurate de que la base de datos (ej. `crud`) ya exista en tu servidor MySQL.

### 4. Generar clave de aplicacion

```bash
php artisan key:generate
```

### 5. Ejecutar migraciones

```bash
php artisan migrate
```

Esto crea todas las tablas necesarias (products, users, sessions, cache, jobs).

### 6. Instalar y compilar assets del frontend

```bash
npm install
npm run build
```

### 7. Iniciar el servidor de desarrollo

```bash
php artisan serve
```

Visita `http://localhost:8000` en tu navegador.

---

## Variables de Entorno

| Variable | Descripcion | Valor por defecto |
|---|---|---|
| `APP_NAME` | Nombre de la aplicacion | `CRUD` |
| `APP_ENV` | Entorno de la aplicacion | `local` |
| `APP_KEY` | Cadena aleatoria de 32 caracteres (auto-generada) | *(vacia)* |
| `APP_DEBUG` | Activar salida detallada de errores | `true` |
| `APP_URL` | URL base de la aplicacion | `http://localhost` |
| `DB_CONNECTION` | Driver de base de datos (`sqlite` o `mysql`) | `sqlite` |
| `DB_HOST` | Host de MySQL | `127.0.0.1` |
| `DB_PORT` | Puerto de MySQL | `3306` |
| `DB_DATABASE` | Nombre de la base de datos MySQL | `crud` |
| `DB_USERNAME` | Usuario de MySQL | `root` |
| `DB_PASSWORD` | Contrasena de MySQL | *(vacia)* |

---

## Estructura del Proyecto

```
├── app/
│   ├── Http/Controllers/ProductController.php   # Logica CRUD
│   └── Models/Product.php                       # Modelo Product
├── config/                                      # Archivos de configuracion de Laravel
├── database/
│   ├── migrations/                              # Esquemas de tablas
│   └── database.sqlite                          # Base de datos SQLite (si se usa)
├── resources/views/
│   ├── layouts/main.blade.php                   # Layout principal
│   ├── index.blade.php                          # Pagina de inicio
│   └── products/                                # Vistas CRUD
├── routes/
│   └── web.php                                  # Todas las rutas de la aplicacion
├── .env.example                                 # Plantilla del entorno
├── .env                                         # Tu configuracion de entorno
└── README.es.md                                 # Este archivo
```

---

## Rutas

| Metodo | URI | Nombre | Descripcion |
|--------|-----|--------|-------------|
| GET | `/` | - | Pagina de inicio |
| GET | `/products` | `read_products` | Listar todos los productos |
| GET | `/products/create` | `create_product` | Mostrar formulario de creacion |
| POST | `/products/store` | `store_product` | Crear un nuevo producto |
| PUT | `/products/{product}` | `update_product` | Actualizar un producto existente |
| DELETE | `/products/{product}` | `destroy_product` | Eliminar un producto |

---

## Construido Con

- [Laravel 12](https://laravel.com/)
- [Bootstrap 5](https://getbootstrap.com/)
- [Vite](https://vitejs.dev/)
- SQLite / MySQL
