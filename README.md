# CRUD de Productos — Fetch API + PHP OOP + MySQL

Aplicación web para **guardar, editar, buscar** (y eliminar como reto extra) productos mediante un formulario dinámico. El frontend envía los datos con `fetch` + `FormData` a un backend en PHP orientado a objetos que usa PDO y responde siempre en JSON.

**Universidad Tecnológica de Panamá** · Facultad de Ingeniería en Sistemas · Desarrollo Web · Grupo 1S3122 · Instructora: Ing. Irina Fong

## Tecnologías

- HTML5 + **Bootstrap 5** (diseño, botones y alerts)
- JavaScript (**Fetch API**, `FormData`, `async/await`, `switch`)
- **SweetAlert2** (alertas de éxito, error y confirmación)
- **PHP 8** orientado a objetos + **PDO** (consultas preparadas)
- **MySQL** (WampServer)

## Estructura del proyecto

```
Tarea del CRUD/
├── Modelo/
│   ├── conexion.php     # Clase DB (singleton, PDO): insertSeguro, updateSeguro, deleteSeguro, query
│   └── Productos.php    # Clase Producto: validar, guardar, editar, buscar, eliminar
├── capturas/            # Capturas de la ejecución
├── database.sql         # Script de la base de datos y la tabla
├── index.html           # Formulario + buscador + tabla
├── registrar.php        # Controlador: switch($_POST['Accion']) → respuesta JSON
├── script.js            # Eventos, fetch, validación en cliente y SweetAlert2
└── README.md
```

## Instalación

1. Instalar y encender **WampServer** (o XAMPP).
2. Copiar la carpeta en `C:\wamp64\www\Tarea del CRUD`.
3. Crear la base de datos importando [database.sql](database.sql) desde **phpMyAdmin** (pestaña *Importar*) o por consola:
   ```bash
   mysql -uroot < database.sql
   ```
4. Si tu MySQL usa otra contraseña para `root`, ajustarla en [Modelo/conexion.php](Modelo/conexion.php).
5. Abrir `http://localhost/Tarea%20del%20CRUD/`.

### Tabla `productos`

| Campo | Tipo | Restricción |
|---|---|---|
| id | INT | AUTO_INCREMENT, PRIMARY KEY |
| codigo | VARCHAR(20) | NOT NULL |
| producto | VARCHAR(100) | NOT NULL |
| precio | DECIMAL(10,2) | NOT NULL |
| cantidad | INT | NOT NULL |

## Cómo funciona

El formulario envía un campo `Accion` y `registrar.php` lo procesa con un `switch`:

| Accion | Qué hace |
|---|---|
| `Guardar` | Valida e inserta un producto nuevo |
| `Modificar` | Valida y actualiza un producto existente |
| `Buscar` | Filtra por código o nombre (coincidencia parcial) |
| `Listar` | Devuelve todos los productos |
| `Eliminar` | Borra un producto por id (extra) |

Respuesta JSON (siempre con este formato, sin ruido en la salida):

```json
{ "success": false, "message": "Producto no creado", "accion": "Guardar",
  "errors": { "Cantidad": "La cantidad mínima es 1." } }
```

### Reglas de negocio y validaciones

- Todos los campos son obligatorios; se validan en **JavaScript** y en **PHP**.
- **Cantidad mínima 1 al registrar** (un producto nuevo nace con existencias) y **0 al modificar** (un producto agotado puede seguir editándose).
- El código no puede repetirse.
- Consultas con **PDO preparado** contra inyección SQL; la tabla escapa el HTML al pintar los datos.
- Errores del servidor capturados con `try/catch` y devueltos como JSON.

## Capturas de ejecución

**1. Formulario inicial** — alert informativo de Bootstrap, formulario, buscador y tabla.

![Formulario vacío](capturas/01-formulario-vacio.png)

**2. Validación (cantidad 0 al registrar)** — alert de Bootstrap, campo marcado y SweetAlert2.

![Error de validación](capturas/02-error-validacion.png)

**3. Guardar producto** — alerta de éxito.

![Guardar con éxito](capturas/03-guardar-exito.png)

**4. Tabla actualizada** con `ListarProductos()`.

![Tabla de productos](capturas/04-tabla-productos.png)

**5. Código duplicado** — error devuelto por el servidor.

![Código duplicado](capturas/05-error-codigo-duplicado.png)

**6. Modo edición** — el botón cambia a *Actualizar*.

![Modo editar](capturas/06-modo-editar.png)

**7. Modificar** — se permite cantidad 0 (producto agotado).

![Modificar con éxito](capturas/07-modificar-exito.png)

**8. Búsqueda** por código o nombre.

![Buscar](capturas/08-buscar.png)

**9. Confirmación al eliminar** (reto extra).

![Confirmar eliminar](capturas/09-confirmar-eliminar.png)
