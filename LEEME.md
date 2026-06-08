# Alexander Clothing Store — Arquitectura desacoplada (PDO + API REST + HTML/JS)

Proyecto académico reestructurado: el **backend** solo expone una **API REST en JSON**
(con **PDO** y clases bajo MVC) y el **frontend** es **HTML + JavaScript** (sin PHP en las
vistas) que consume esa API. Hay dos aplicaciones independientes: `panel/` (administración) y
`web/` (tienda para clientes).

## 1. Instalación en XAMPP

1. Copia la carpeta `alexander_cloting_store/` dentro de `c:\xampp\htdocs\`.
2. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
3. Abre phpMyAdmin e **importa** `config/base_de_datos.sql` (crea la base `tienda_alexander`
   con datos iniciales).
4. Si tu MySQL usa usuario/clave distintos a `root` / (vacío), edítalos en:
   - `panel/config/database.php`
   - `web/config/database.php`

## 2. Acceso

- **Panel:**  `http://localhost/alexander_cloting_store/panel/`
  - Administrador: `admin@tienda.com` / `admin123`
  - (Los vendedores se crean desde el panel, en Usuarios.)
- **Tienda:**  `http://localhost/alexander_cloting_store/web/`
  - Los clientes se registran desde la propia tienda (botón "Registrarse").

> Si el login del admin falla, ejecuta una vez `http://localhost/alexander_cloting_store/config/actualizar_admin.php`
> para regenerar el hash de la contraseña.

## 3. Cómo está organizado

```
<app>/
├── config/database.php        # credenciales (las lee el backend)
├── index.php                  # redirige al frontend
├── backend/                   # SOLO lógica + datos (devuelve JSON)
│   ├── index.php              # front controller de la API
│   ├── core/                  # Database (PDO), Router, Controller base, Helpers
│   ├── models/                # clases *Model con consultas preparadas (PDO)
│   ├── controllers/           # clases *Controller que responden JSON
│   └── uploads/productos/     # imágenes subidas (solo panel)
└── frontend/
    └── views/
        ├── html/<modulo>/     # lista.html, formulario.html ...
        ├── css/               # estilos
        └── js/                # config.js, api.js + lógica por módulo
```

## 4. La API REST

Todas las peticiones entran por `backend/index.php` y siguen este patrón:

| Método | Ruta                      | Acción                         |
|--------|---------------------------|--------------------------------|
| GET    | `/recurso`                | listar                         |
| GET    | `/recurso/{id}`           | ver uno                        |
| POST   | `/recurso`                | crear                          |
| PUT    | `/recurso/{id}`           | actualizar                     |
| DELETE | `/recurso/{id}`           | eliminar                       |
| POST   | `/auth/login`             | iniciar sesión                 |
| GET    | `/auth/me`                | usuario en sesión              |
| POST   | `/auth/logout`            | cerrar sesión                  |

Recursos del **panel**: `auth`, `home`, `categorias`, `productos`, `usuarios`, `ventas`, `reservas`.
Recursos de la **web**: `auth`, `registro`, `inicio`, `productos`, `carrito`, `reservas`, `ubicacion`.

El frontend detecta solo la URL base de la API (busca la carpeta `/panel/` o `/web/`), así que
funciona aunque cambies el nombre de la carpeta del proyecto.

## 5. Notas

- Autenticación por **sesión de PHP** (mismo origen). El panel solo deja entrar a
  administradores (rol 1) y vendedores (rol 2); la tienda, a clientes (rol 3).
- Las contraseñas se guardan con **bcrypt** (`password_hash`).
- En "Nueva venta" y en las reservas, **los precios se toman de la base de datos**, no del
  navegador (más seguro). La venta descuenta stock dentro de una transacción.
- El carrito de la tienda se guarda en el navegador (localStorage) hasta confirmar la reserva.
- Roles y permisos se validan en el backend, no solo en el menú.
