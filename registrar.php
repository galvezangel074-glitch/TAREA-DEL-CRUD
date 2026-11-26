<?php
// Debe ir al inicio: la salida es SOLO JSON.
header('Content-Type: application/json; charset=utf-8');
ob_start(); // captura cualquier "ruido" accidental

require_once __DIR__ . '/Modelo/Productos.php';

$response = ['success' => false, 'message' => 'Acción no válida', 'accion' => '', 'errors' => []];

try {
    $accion = $_POST['Accion'] ?? '';
    $response['accion'] = $accion;

    // Controlador central de acciones
    switch ($accion) {
        case 'Guardar':
            $p = new Producto($_POST);
            if ($p->guardar()) {
                $response['success'] = true;
                $response['message'] = 'Producto creado correctamente';
            } else {
                $response['message'] = 'Producto no creado';
                $response['errors']  = $p->errors;
            }
            break;

        case 'Modificar':
            $p = new Producto($_POST);
            if ($p->editar()) {
                $response['success'] = true;
                $response['message'] = 'Producto actualizado correctamente';
            } else {
                $response['message'] = 'Producto no actualizado';
                $response['errors']  = $p->errors;
            }
            break;

        case 'Buscar':
        case 'Listar':
            $response['success'] = true;
            $response['message'] = 'Consulta realizada';
            $response['data']    = Producto::buscar($accion === 'Buscar' ? ($_POST['Texto'] ?? '') : '');
            break;

        case 'Eliminar':
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0 && Producto::eliminar($id)) {
                $response['success'] = true;
                $response['message'] = 'Producto eliminado correctamente';
            } else {
                $response['message'] = 'No se pudo eliminar el producto';
            }
            break;

        default:
            http_response_code(400);
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    $response['success'] = false;
    $response['message'] = 'Error del servidor: ' . $e->getMessage();
}

ob_end_clean(); // descarta cualquier salida no JSON
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
