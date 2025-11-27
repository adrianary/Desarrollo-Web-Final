<?php

require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../utils/ProductoValidator.php';

class ProductoController
{
    public static function listar()
    {
        header("Content-Type: application/json");
        echo json_encode(ProductoModel::obtenerTodos());
    }

    public static function obtener($id)
    {
        header("Content-Type: application/json");

        $producto = ProductoModel::obtenerPorId($id);

        if (!$producto) {
            http_response_code(404);
            echo json_encode(["error" => "Producto no encontrado"]);
            return;
        }

        echo json_encode($producto);
    }

    public static function crear()
    {
        header("Content-Type: application/json");

        $data = json_decode(file_get_contents("php://input"), true);

        $errores = ProductoValidator::validarProducto($data);

        if (!empty($errores)) {
            http_response_code(400);
            echo json_encode(["errores" => $errores]);
            return;
        }

        $nuevo = ProductoModel::agregar($data);

        echo json_encode([
            "mensaje" => "Producto creado exitosamente",
            "producto" => $nuevo
        ]);
    }

    public static function editar($id)
    {
        header("Content-Type: application/json");

        $data = json_decode(file_get_contents("php://input"), true);
        $errores = ProductoValidator::validarProducto($data);

        if (!empty($errores)) {
            http_response_code(400);
            echo json_encode(["errores" => $errores]);
            return;
        }

        $editado = ProductoModel::editar($id, $data);

        if (!$editado) {
            http_response_code(404);
            echo json_encode(["error" => "Producto no encontrado"]);
            return;
        }

        echo json_encode([
            "mensaje" => "Producto actualizado",
            "producto" => $editado
        ]);
    }

    public static function eliminar($id)
    {
        header("Content-Type: application/json");

        $result = ProductoModel::eliminar($id);

        if ($result === false) {
            http_response_code(404);
            echo json_encode(["error" => "Producto no encontrado"]);
            return;
        }

        echo json_encode(["mensaje" => "Producto eliminado"]);
    }

    public static function promocion($id)
    {
        header("Content-Type: application/json");

        $data = json_decode(file_get_contents("php://input"), true);
        $errores = ProductoValidator::validarPromocion($data);

        if (!empty($errores)) {
            http_response_code(400);
            echo json_encode(["errores" => $errores]);
            return;
        }

        $p = ProductoModel::crearPromocion($id, $data["descuento"]);

        if (!$p) {
            http_response_code(404);
            echo json_encode(["error" => "Producto no encontrado"]);
            return;
        }

        echo json_encode([
            "mensaje" => "Promoción creada",
            "producto" => $p
        ]);
    }
}
