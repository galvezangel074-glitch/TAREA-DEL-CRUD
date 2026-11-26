<?php
require_once __DIR__ . '/conexion.php';

/**
 * Clase Producto: propiedades, validación y operaciones CRUD.
 */
class Producto
{
    public ?int $id = null;
    public string $codigo = '';
    public string $producto = '';
    public $precio = null;
    public $cantidad = null;

    /** Errores de validación: campo => mensaje */
    public array $errors = [];

    private DB $db;

    public function __construct(array $datos = [])
    {
        $this->db       = DB::getInstance();
        $this->id       = isset($datos['id']) && $datos['id'] !== '' ? (int) $datos['id'] : null;
        $this->codigo   = trim($datos['Codigo'] ?? '');
        $this->producto = trim($datos['Producto'] ?? '');
        $this->precio   = isset($datos['Precio']) ? trim($datos['Precio']) : '';
        $this->cantidad = isset($datos['Cantidad']) ? trim($datos['Cantidad']) : '';
    }

    /**
     * Valida los campos. $minCantidad: 1 al guardar, 0 al modificar
     * (un producto agotado debe poder editarse).
     */
    public function validar(int $minCantidad): bool
    {
        $this->errors = [];

        if ($this->codigo === '') {
            $this->errors['Codigo'] = 'El código es obligatorio.';
        } elseif (mb_strlen($this->codigo) > 20) {
            $this->errors['Codigo'] = 'El código no puede superar 20 caracteres.';
        }

        if ($this->producto === '') {
            $this->errors['Producto'] = 'El nombre del producto es obligatorio.';
        } elseif (mb_strlen($this->producto) > 100) {
            $this->errors['Producto'] = 'El producto no puede superar 100 caracteres.';
        }

        if ($this->precio === '' || !is_numeric($this->precio)) {
            $this->errors['Precio'] = 'El precio es obligatorio y debe ser numérico.';
        } elseif ((float) $this->precio < 0 || (float) $this->precio > 99999999.99) {
            $this->errors['Precio'] = 'El precio debe estar entre 0 y 99999999.99.';
        }

        if ($this->cantidad === '' || filter_var($this->cantidad, FILTER_VALIDATE_INT) === false) {
            $this->errors['Cantidad'] = 'La cantidad es obligatoria y debe ser un entero.';
        } elseif ((int) $this->cantidad < $minCantidad) {
            $this->errors['Cantidad'] = "La cantidad mínima es $minCantidad.";
        }

        return empty($this->errors);
    }

    /** ¿Existe otro producto con el mismo código? */
    private function codigoDuplicado(): bool
    {
        $filas = $this->db->query(
            'SELECT id FROM productos WHERE codigo = :c AND id <> :id LIMIT 1',
            ['c' => $this->codigo, 'id' => $this->id ?? 0]
        );
        return !empty($filas);
    }

    private function datos(): array
    {
        return [
            'codigo'   => $this->codigo,
            'producto' => $this->producto,
            'precio'   => number_format((float) $this->precio, 2, '.', ''),
            'cantidad' => (int) $this->cantidad,
        ];
    }

    /** Inserta un producto nuevo. */
    public function guardar(): bool
    {
        if (!$this->validar(1)) {
            return false;
        }
        if ($this->codigoDuplicado()) {
            $this->errors['Codigo'] = 'Ya existe un producto con ese código.';
            return false;
        }
        $this->id = $this->db->insertSeguro('productos', $this->datos());
        return true;
    }

    /** Actualiza un producto existente. */
    public function editar(): bool
    {
        if ($this->id === null) {
            $this->errors['id'] = 'Falta el id del producto a modificar.';
            return false;
        }
        if (!$this->validar(0)) {
            return false;
        }
        if ($this->codigoDuplicado()) {
            $this->errors['Codigo'] = 'Ya existe otro producto con ese código.';
            return false;
        }
        return $this->db->updateSeguro('productos', $this->datos(), $this->id);
    }

    /** Busca por código o nombre (coincidencia parcial). Sin texto lista todo. */
    public static function buscar(string $texto = ''): array
    {
        $db = DB::getInstance();
        $texto = trim($texto);
        if ($texto === '') {
            return $db->query('SELECT * FROM productos ORDER BY id DESC');
        }
        return $db->query(
            'SELECT * FROM productos WHERE codigo LIKE :t1 OR producto LIKE :t2 ORDER BY id DESC',
            ['t1' => "%$texto%", 't2' => "%$texto%"]
        );
    }

    /** Elimina por id (reto extra). */
    public static function eliminar(int $id): bool
    {
        return DB::getInstance()->deleteSeguro('productos', $id) > 0;
    }
}
