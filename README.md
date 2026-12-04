# SISTEMA DE VENTAS – UniNorte (MVC)

Sistema de ventas desarrollado con **PHP, MySQL (PDO), JavaScript, AJAX, HTML y CSS**, siguiendo la arquitectura **MVC** y utilizando el template administrativo **BRACKET** en todas sus pantallas.

Trabajo Práctico Final – Programación IV – Ingeniería Informática.

## Módulos

| Módulo | Descripción |
|---|---|
| **Login** | Inicio de sesión con `password_verify()`, sesiones con `session_start()`, cierre de sesión y acceso solo para usuarios activos (`est = 1`). |
| **Dashboard** | Nombre del usuario autenticado y tarjetas con productos activos, inactivos y totales obtenidos por consultas SQL. |
| **Usuarios** | Listado, registro, edición, búsqueda mientras se escribe y eliminación lógica (`est = 0`, `fech_elim`). Contraseñas con `password_hash()`. |
| **Productos** | CRUD de productos desarrollado en clase. |

## Estructura (MVC)

```
├── config/
│   ├── conexion.php          Conexión PDO + inicio de sesión
│   ├── config.example.php    Plantilla de credenciales (se versiona)
│   ├── config.php            Credenciales reales (NO se versiona)
│   └── sesion.php            Protección de páginas internas
├── controller/
│   ├── producto.php
│   └── usuario.php           CRUD, login (acceso) y logout (salir)
├── model/
│   ├── Producto.php
│   └── Usuario.php
├── view/
│   ├── Login/login.js
│   ├── HOME/                 Dashboard
│   ├── MntProducto/          Mantenimiento de productos
│   ├── MntUsuario/           Mantenimiento de usuarios
│   └── MainHead/             Partes comunes del template (head, menú, header, js)
├── public/                   Recursos del template BRACKET (css, js, lib, img)
├── database/ventas.sql       Script de la base de datos
└── index.php                 Pantalla de Login
```

## Instalación local (XAMPP / Laragon)

1. Copiar la carpeta del proyecto en `htdocs` (o `www`).
2. Importar `database/ventas.sql` desde phpMyAdmin.
3. Copiar `config/config.example.php` como `config/config.php` y completar los datos de la base.
4. Abrir `http://localhost/<carpeta-del-proyecto>/`.

### Primer usuario

La tabla `tm_usuario` se crea **vacía**. Mientras no exista ningún usuario activo, la pantalla de Login muestra el enlace **"Registrar el primer usuario"**, que abre el mismo formulario del módulo de usuarios. Una vez creado, ese enlace desaparece y los demás usuarios se registran desde **Mantenimiento → Usuarios**. Así ningún usuario se carga con sentencias SQL.

## Tabla `tm_usuario`

| Campo | Tipo | Descripción |
|---|---|---|
| usu_id | INT(11) | Identificador, autoincremental |
| usu_nom | VARCHAR(150) | Nombre del usuario |
| usu_sesion | VARCHAR(150) | Nombre de usuario para iniciar sesión |
| usu_clave | VARCHAR(255) | Contraseña con `password_hash()` |
| fech_crea | DATETIME | Fecha de creación |
| fech_modi | DATETIME | Fecha de última modificación |
| fech_elim | DATETIME | Fecha de eliminación lógica |
| est | INT(1) | 1 = Activo, 0 = Eliminado lógicamente |

## Despliegue (InfinityFree)

1. Crear una cuenta en InfinityFree y una cuenta de hosting (subdominio gratuito).
2. En **MySQL Databases** crear una base de datos. Anotar *MySQL Hostname*, *Username*, *Password* y *Database name*.
3. Abrir **phpMyAdmin** de esa base e importar `database/ventas.sql` **sin** las líneas `CREATE DATABASE` y `USE db_sistema_ventas` (la base ya existe con otro nombre).
4. Subir el contenido del proyecto a la carpeta `htdocs` con el **File Manager** o FileZilla, respetando la estructura de carpetas.
5. En el servidor, crear `config/config.php` (a partir de `config.example.php`) con los datos del paso 2:
   ```php
   define("DB_HOST", "sqlXXX.infinityfree.com");
   define("DB_NAME", "if0_XXXXXXXX_db_sistema_ventas");
   define("DB_USER", "if0_XXXXXXXX");
   define("DB_PASS", "********");
   ```
6. Entrar a la URL pública, registrar el primer usuario desde el Login y comprobar: usuarios, login/logout, protección de páginas, Dashboard y CRUD de productos.

> Las credenciales reales de la base de datos están solo en `config/config.php`, que figura en `.gitignore` y no se sube al repositorio.
