<?php
namespace App\Datos;

class Catalogo
{
    public static function todos(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Fotografía', 'precio' => 12],
            ['id' => 2, 'nombre' => 'Robótica', 'precio' => 18],
            ['id' => 3, 'nombre' => 'Dibujo', 'precio' => 10],
        ];
    }

    public static function buscar(int $id): ?array
    {
        foreach (self::todos() as $taller) {
            if ($taller['id'] === $id) {
                return $taller;
            }
        }
        return null;
    }
}