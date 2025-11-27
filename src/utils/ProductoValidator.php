<?php

class ProductoValidator
{
    public static function validarProducto($data)
    {
        $errores = [];

        if (!isset($data['nombre']) || strlen(trim($data['nombre'])) < 2) {
            $errores[] = "Nombre inválido";
        }

        if (!isset($data['descripcion']) || strlen(trim($data['descripcion'])) < 2) {
            $errores[] = "Descripción inválida";
        }

        if (!isset($data['precio']) || !is_numeric($data['precio']) || $data['precio'] <= 0) {
            $errores[] = "Precio inválido";
        }

        return $errores;
    }

    public static function validarPromocion($data)
    {
        $errores = [];

        if (!isset($data['descuento']) || !is_numeric($data['descuento']) || $data['descuento'] <= 0 || $data['descuento'] > 100) {
            $errores[] = "Descuento inválido (1 a 100)";
        }

        return $errores;
    }
}
