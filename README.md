# CRUD Delivery Laravel

Aplicación web desarrollada con Laravel para la gestión CRUD de clientes, direcciones de entrega, productos, categorías y detalles, con autenticación de usuarios.

## Vista previa

| Creación y listado de clientes | Detalle y eliminación de cliente |
| :---: | :---: |
| ![Creación y listado de clientes](docs/screenshots/Diapositiva31.JPG) | ![Detalle y eliminación de cliente](docs/screenshots/Diapositiva32.JPG) |

## Características principales

- Autenticación de usuarios con Laravel UI (inicio de sesión, registro, verificación y restablecimiento de contraseña).
- Gestión CRUD de **Clientes** (nombres, apellidos, dirección, DPI y teléfono).
- Gestión CRUD de **Direcciones de entrega** vinculadas a cada cliente (dirección, referencia, ciudad y zona).
- Gestión CRUD de **Categorías** y **Productos** (nombre, descripción, cantidad, marca, precio, descuento y relación con categoría).
- Gestión CRUD de **Detalles** (nombre, imagen, precio y estilo) y módulo adicional de **Migrantes** definido en rutas, modelos y migraciones.
- Paginación en listados, protección CSRF en formularios y validación en servidor desde las reglas de cada modelo.

## Tecnologías utilizadas

- **Backend:** PHP (`^8.0.2`), Laravel (`^9.19`), Laravel UI (`^4.1`), Laravel Sanctum (`^3.0`)
- **Frontend:** Blade, Bootstrap 5 (`^5.2.1`), Sass, Vite (`^3.0.0`), Axios
- **Base de datos:** MySQL (migraciones Eloquent)
- **Generación de código:** Ibex CRUD Generator (`ibex/crud-generator`)

## Contexto y estado del proyecto

Proyecto académico enfocado en la implementación de operaciones CRUD, relaciones entre tablas y vistas Blade con Laravel.

Limitaciones comprobadas en la implementación actual:
- Solo la navegación principal y las rutas de `direcciones`, `/home` y la segunda definición de `clientes` aplican el middleware `auth`; las demás rutas de recursos permanecen sin protección en `routes/web.php`.
- Los métodos `down()` de las migraciones personalizadas están vacíos y no incluyen reversión automática.
- No incluye seeders con datos iniciales ni pruebas automatizadas personalizadas más allá de las plantillas base de Laravel.

## Autor y colaboradores

- **Daniel Alejandro Arita Leiva** — Desarrollo del proyecto (único contribuyente registrado en el historial Git).
