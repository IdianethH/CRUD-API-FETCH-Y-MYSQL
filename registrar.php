<?php
header("Content-Type: application/json");
require_once "Modelo/Productos.php";

$accion = $_POST['Accion'] ?? $_GET['Accion'] ?? '';

$p = new Producto();

switch ($accion) {

    case 'Guardar':
        $p->codigo   = trim($_POST['codigo']   ?? '');
        $p->producto = trim($_POST['producto'] ?? '');
        $p->precio   = (float)($_POST['precio']   ?? 0);
        $p->cantidad = (int)($_POST['cantidad'] ?? 0);
        echo json_encode($p->guardar());
        break;

    case 'Modificar':
        $id = (int)($_POST['id'] ?? 0);
        $p->codigo   = trim($_POST['codigo']   ?? '');
        $p->producto = trim($_POST['producto'] ?? '');
        $p->precio   = (float)($_POST['precio']   ?? 0);
        $p->cantidad = (int)($_POST['cantidad'] ?? 0);
        echo json_encode($p->editar($id));
        break;

    case 'Buscar':
        $termino = trim($_GET['termino'] ?? '');
        $datos   = $p->buscar($termino);
        echo json_encode(["success" => true, "data" => $datos]);
        break;

    case 'Listar':
        $datos = $p->listar();
        echo json_encode(["success" => true, "data" => $datos]);
        break;
        
    case 'Eliminar':
    $id = (int)($_POST['id'] ?? 0);
    echo json_encode($p->eliminar($id));
    break;

    default:
        echo json_encode(["success" => false, "message" => "Acción no reconocida."]);
        break;
}