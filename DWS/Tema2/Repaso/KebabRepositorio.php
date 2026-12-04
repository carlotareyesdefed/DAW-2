<?php
declare(strict_types=1);

class KebabRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** @return array<int,array<string,mixed>> */
    public function listarProductos(): array
    {
        $sql = 'SELECT * FROM producto ORDER BY nombre ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    /** @return array<string,mixed>|null */
    public function buscarProducto(int $id): ?array
    {
        $sql = 'SELECT * FROM producto WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $producto = $stmt->fetch();
        return $producto === false ? null : $producto;
    }

    public function guardarPedido(string $cliente, int $productoId, int $cantidad, string $salsa): void
    {
        $sql = 'INSERT INTO pedido(cliente, producto_id, cantidad, salsa)
                    VALUES (?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$cliente, $productoId, $cantidad, $salsa]);
    }

    /** @return array<int,array<string,mixed>> */
    public function listarPedidos(): array
    {
        $sql = 'SELECT ped.id , ped.cliente , prod.nombre AS producto , ped.cantidad, ped.salsa
                FROM pedido AS ped
                INNER JOIN producto AS prod ON prod.id = ped.producto_id
                ORDER BY ped.id DESC;';
        return $this->pdo->query($sql)->fetchAll();
    }
}
