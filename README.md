<div align="center">

<img src="docs/img/logo-utp.png" alt="UTP" height="110">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="docs/img/logo-fisc.png" alt="FISC" height="110">

# UNIVERSIDAD TECNOLÓGICA DE PANAMÁ

**FACULTAD DE INGENIERÍA DE SISTEMAS COMPUTACIONALES**<br>
**CAMPUS VÍCTOR LEVIS SASSO**<br>
**DESARROLLO WEB**

## 🧪 Laboratorio – CRUD con Fetch API, PHP OOP y MySQL

**Tema:** CRUD de productos (Guardar, Editar y Buscar) con formulario dinámico<br>
**Lenguaje de programación:** PHP · JavaScript · **II Semestre 2026**<br>
**Instructor:** Ing. Irina Fong · **Grupo:** 1S3122

**Estudiantes:**<br>
Angel Galvez · 8-1038-857

<br>

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Fetch_API-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![SweetAlert2](https://img.shields.io/badge/SweetAlert2-11-F27474?style=for-the-badge&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-2.4-D22128?style=for-the-badge&logo=apache&logoColor=white)
![WampServer](https://img.shields.io/badge/WampServer-64_bits-FF0040?style=for-the-badge&logo=windows&logoColor=white)

</div>

---

## 📑 Tabla de contenido
1. [Requisitos previos](#1-requisitos-previos)
2. [Introducción y objetivo](#2-introducción-y-objetivo)
3. [Estructura del proyecto](#3-estructura-del-proyecto)
4. [Capturas de ejecución](#4-capturas-de-ejecución)
5. [Documentación técnica de funciones](#5-documentación-técnica-de-funciones)
6. [Dificultades y soluciones](#6-dificultades-y-soluciones)
7. [Conclusiones](#7-conclusiones)
8. [Referencias](#8-referencias)
9. [Fecha de ejecución del laboratorio](#9-fecha-de-ejecución-del-laboratorio)

---

## 1. Requisitos previos

### 1.1 Prerrequisitos (ecosistema de desarrollo del laboratorio)

|  | Tecnología | Requisito | Versión utilizada |
|:-:|---|---|---|
| <img src="https://skillicons.dev/icons?i=php" width="36"> | **PHP** | 7.4 o superior con extensión `pdo_mysql` | 8.3.28 |
| <img src="https://skillicons.dev/icons?i=mysql" width="36"> | **MySQL** | Base de datos `productosdb` | MySQL 8.4.7 |
| <img src="https://skillicons.dev/icons?i=apache" width="36"> | **Servidor web** | Apache | Apache 2.4.65 |
| <img src="https://skillicons.dev/icons?i=js" width="36"> | **JavaScript** | Navegador moderno con Fetch API | ES2020+ |
| <img src="https://skillicons.dev/icons?i=bootstrap" width="36"> | **Bootstrap** | CDN (no requiere instalación) | 5.3.3 |
| 🍬 | **SweetAlert2** | CDN (no requiere instalación) | 11 |
| <img src="https://skillicons.dev/icons?i=windows" width="36"> | **Paquete de servidor local** | XAMPP, WampServer o Laragon | WampServer (64 bits) |
| <img src="https://skillicons.dev/icons?i=vscode" width="36"> | **Editor de código** | Visual Studio Code (recomendado) | Visual Studio Code |
| <img src="https://skillicons.dev/icons?i=git" width="36"> | **Git / GitHub** | Control de versiones y entrega | Git · GitHub |

### 1.2 Instalación desde este repositorio

```bash
# Clonar dentro de la carpeta publicada por Apache (WampServer: C:\wamp64\www)
cd C:\wamp64\www
git clone https://github.com/galvezangel074-glitch/TAREA-DEL-CRUD.git "Tarea del CRUD"

# Crear la base de datos y la tabla
mysql -uroot < "Tarea del CRUD/database.sql"

# Iniciar WampServer y abrir en el navegador:
# http://localhost/Tarea%20del%20CRUD/
```

> La base de datos también se puede crear desde **phpMyAdmin** (`http://localhost/phpmyadmin`) con la pestaña *Importar* y el archivo [database.sql](database.sql). Si tu MySQL usa contraseña para `root`, ajústala en [Modelo/conexion.php](Modelo/conexion.php).

### 1.3 Tabla `productos`

| Campo | Tipo | Restricción |
|---|---|---|
| `id` | INT | AUTO_INCREMENT, PRIMARY KEY |
| `codigo` | VARCHAR(20) | NOT NULL |
| `producto` | VARCHAR(100) | NOT NULL |
| `precio` | DECIMAL(10,2) | NOT NULL |
| `cantidad` | INT | NOT NULL |

---

## 2. Introducción y objetivo

Aplicación web dinámica bajo la arquitectura **cliente-servidor**: el frontend envía peticiones asíncronas con **Fetch API** y `FormData` a un backend en **PHP orientado a objetos** con **MySQL** (PDO), que responde siempre en **JSON**.

**Objetivos específicos**

- Refactorizar la comunicación entre frontend y backend con una interfaz JSON limpia (`success`, `message`, `accion`, `errors`).
- Aplicar buenas prácticas de seguridad: **PDO con consultas preparadas** y validación en cliente (JS) y servidor (PHP).
- Centralizar las operaciones CRUD en un controlador con estructuras `switch` (PHP y JavaScript).
- Depurar peticiones asíncronas con el Inspector de Red y la Consola del navegador.
- Mostrar resultados amigables con **SweetAlert2** y **alerts de Bootstrap**.

**Reglas del negocio**

- Todos los campos son obligatorios y se validan en JavaScript y en PHP.
- **Cantidad mínima 1 al registrar** (un producto nuevo nace con existencias) y **0 al modificar** (un producto agotado puede seguir editándose).
- El código del producto no puede repetirse.
- Extras: eliminar productos y buscar por código o nombre.

---

## 3. Estructura del proyecto

```
Tarea del CRUD/
├── Modelo/
│   ├── conexion.php     # Clase DB (singleton, PDO): insertSeguro, updateSeguro, deleteSeguro, query
│   └── Productos.php    # Clase Producto: validar, guardar, editar, buscar, eliminar
├── capturas/            # Capturas de la ejecución
├── docs/img/            # Logos institucionales
├── database.sql         # Script de la base de datos y la tabla
├── index.html           # Formulario + buscador + tabla (Bootstrap)
├── registrar.php        # Controlador: switch($_POST['Accion']) → respuesta JSON
├── script.js            # Eventos, fetch, validación en cliente y SweetAlert2
└── README.md
```

---

## 4. Capturas de ejecución

**4.1 Formulario inicial** — alert informativo de Bootstrap, formulario, buscador y tabla.

![Formulario vacío](capturas/01-formulario-vacio.png)

**4.2 Validación (cantidad 0 al registrar)** — alert de Bootstrap, campo marcado y SweetAlert2.

![Error de validación](capturas/02-error-validacion.png)

**4.3 Guardar producto** — alerta de éxito.

![Guardar con éxito](capturas/03-guardar-exito.png)

**4.4 Tabla actualizada** con `ListarProductos()`.

![Tabla de productos](capturas/04-tabla-productos.png)

**4.5 Código duplicado** — error devuelto por el servidor.

![Código duplicado](capturas/05-error-codigo-duplicado.png)

**4.6 Modo edición** — el botón cambia a *Actualizar*.

![Modo editar](capturas/06-modo-editar.png)

**4.7 Modificar** — se permite cantidad 0 (producto agotado).

![Modificar con éxito](capturas/07-modificar-exito.png)

**4.8 Búsqueda** por código o nombre.

![Buscar](capturas/08-buscar.png)

**4.9 Confirmación al eliminar** (reto extra).

![Confirmar eliminar](capturas/09-confirmar-eliminar.png)

---

## 5. Documentación técnica de funciones

### 5.1 Controlador `registrar.php`

Recibe `$_POST` y ejecuta `switch($_POST['Accion'])`. Responde únicamente con `json_encode(...)`; `ob_start()` / `ob_end_clean()` descartan cualquier salida accidental.

| Accion | Descripción |
|---|---|
| `Guardar` | Valida e inserta un producto nuevo |
| `Modificar` | Valida y actualiza un producto existente |
| `Buscar` | Filtra por código o nombre (coincidencia parcial) |
| `Listar` | Devuelve todos los productos |
| `Eliminar` | Borra un producto por id (extra) |

```json
{ "success": false, "message": "Producto no creado", "accion": "Guardar",
  "errors": { "Cantidad": "La cantidad mínima es 1." } }
```

### 5.2 Clase `DB` — [Modelo/conexion.php](Modelo/conexion.php)

| Método | Descripción |
|---|---|
| `getInstance()` | Singleton: devuelve la única conexión PDO |
| `query($sql, $params)` | Ejecuta una consulta preparada y devuelve las filas |
| `insertSeguro($tabla, $datos)` | `INSERT` preparado; devuelve el id insertado |
| `updateSeguro($tabla, $datos, $id)` | `UPDATE` preparado por id |
| `deleteSeguro($tabla, $id)` | `DELETE` preparado; devuelve filas afectadas |

### 5.3 Clase `Producto` — [Modelo/Productos.php](Modelo/Productos.php)

| Método | Descripción |
|---|---|
| `validar($minCantidad)` | Valida código, producto, precio y cantidad; llena `$errors` |
| `guardar()` | Valida (cantidad ≥ 1), verifica código duplicado e inserta |
| `editar()` | Valida (cantidad ≥ 0), verifica código duplicado y actualiza |
| `buscar($texto)` | Busca por código o producto con `LIKE` (estático) |
| `eliminar($id)` | Elimina por id (estático) |

### 5.4 Frontend — [script.js](script.js)

| Función | Descripción |
|---|---|
| `enviar(formData)` | `fetch` POST a `registrar.php` y devuelve el JSON |
| `ListarProductos(texto)` | Pide el listado o la búsqueda y pinta la tabla |
| `validarCliente(accion)` | Validación previa en JavaScript |
| `mostrarErrores()` / `alertaBootstrap()` | Marca campos inválidos y muestra el alert de Bootstrap |
| `modoFormulario(modo)` | Alterna entre *Registrar* y *Actualizar* (`min` de cantidad 1 o 0) |
| `switch(res.accion)` / `switch(btn.dataset.accion)` | Controlan la respuesta del servidor y los botones de la tabla |

---

## 6. Dificultades y soluciones

| Dificultad | Solución |
|---|---|
| `res.json()` falla si PHP imprime texto, avisos o espacios extra | Cabecera `Content-Type: application/json` al inicio, `ob_start()` / `ob_end_clean()` y un único `echo json_encode(...)` |
| El mismo formulario sirve para guardar y modificar, pero la cantidad mínima cambia | El atributo `min` pasa de 1 a 0 según el modo, y el servidor valida con `validar(1)` o `validar(0)` |
| Inyección SQL en los filtros de búsqueda | Consultas preparadas con parámetros PDO (también en `LIKE`) |
| Inyección de HTML al pintar la tabla | Función `esc()` que escapa los datos antes de insertarlos en el DOM |
| `fetch` no lanza error con códigos HTTP 400/500 | Los errores del servidor también devuelven JSON, que se interpreta antes de mostrar la alerta |

---

## 7. Conclusiones

- Fetch con `FormData` simplifica el envío de formularios sin recargar la página, y un contrato JSON fijo (`success`, `message`, `errors`) mantiene el frontend desacoplado del backend.
- Separar la conexión (`DB`), el modelo (`Producto`) y el controlador (`registrar.php`) hace el código más mantenible y fácil de ampliar.
- Validar en cliente mejora la experiencia, pero la validación en servidor es la que garantiza la integridad de los datos.
- Las consultas preparadas con PDO eliminan el riesgo de inyección SQL en todas las operaciones.

---

## 8. Referencias

- Fong, I. *Guía del CRUD de JSON Fetch*. Universidad Tecnológica de Panamá, 2026.
- MDN Web Docs — [Using the Fetch API](https://developer.mozilla.org/es/docs/Web/API/Fetch_API/Using_Fetch)
- PHP Manual — [PDO](https://www.php.net/manual/es/book.pdo.php)
- [Bootstrap 5.3](https://getbootstrap.com/docs/5.3/)
- [SweetAlert2](https://sweetalert2.github.io/)
- Video guía: https://youtu.be/AXZGTOd8ASk

---

## 9. Fecha de ejecución del laboratorio

**26 de noviembre de 2026**
