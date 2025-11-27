<?php

require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../utils/ProductoValidator.php';

class ProductoController
{
    public static function listar()
    {
        echo json_encode(ProductoModel::obtenerTodos());
    }

    public static function obtener($id)
    {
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
        ProductoModel::eliminar($id);
        echo json_encode(["mensaje" => "Producto eliminado"]);
    }

    public static function promocion($id)
    {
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
