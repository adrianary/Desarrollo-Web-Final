<?php

class ProductoModel
{
    private static $archivo = __DIR__ . '/../../data/productos.json';

    public static function obtenerTodos()
    {
        if (!file_exists(self::$archivo)) return [];
        return json_decode(file_get_contents(self::$archivo), true);
    }

    public static function guardarTodos($productos)
    {
        file_put_contents(self::$archivo, json_encode($productos, JSON_PRETTY_PRINT));
    }

    public static function agregar($nuevo)
    {
        $productos = self::obtenerTodos();
        $nuevo['id'] = uniqid();
        $nuevo['promocion'] = null;
        $productos[] = $nuevo;

        self::guardarTodos($productos);
        return $nuevo;
    }

    public static function obtenerPorId($id)
    {
        foreach (self::obtenerTodos() as $p) {
            if ($p['id'] === $id) return $p;
        }
        return null;
    }

    public static function editar($id, $datos)
    {
        $productos = self::obtenerTodos();

        foreach ($productos as &$p) {
            if ($p['id'] === $id) {
                $p['nombre'] = $datos['nombre'];
                $p['precio'] = $datos['precio'];
                $p['descripcion'] = $datos['descripcion'];
                self::guardarTodos($productos);
                return $p;
            }
        }
        return null;
    }

    public static function eliminar($id)
    {
        $productos = array_filter(self::obtenerTodos(), fn($p) => $p['id'] !== $id);
        self::guardarTodos(array_values($productos));
    }

    public static function crearPromocion($id, $descuento)
    {
        $productos = self::obtenerTodos();

        foreach ($productos as &$p) {
            if ($p['id'] === $id) {

                $precioFinal = $p['precio'] - ($p['precio'] * ($descuento / 100));

                $p['promocion'] = [
                    "descuento" => $descuento,
                    "totalConDescuento" => round($precioFinal, 2)
                ];

                self::guardarTodos($productos);
                return $p;
            }
        }

        return null;
    }
}
