<?php

declare(strict_types=1);

class MisionRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $dificultad): array
    {
        if ($dificultad === null) {
            $sql = 'SELECT * FROM mision ORDER BY id DESC';

            $sentencia = $this->pdo->prepare($sql);
            $sentencia->execute();

        } else {
            $sql = 'SELECT * FROM mision WHERE dificultad = ? ORDER BY id DESC';

            $sentencia = $this->pdo->prepare($sql);
            $sentencia->execute([$dificultad]);
        }

        return $sentencia->fetchAll();
    }

    public function guardar(string $titulo, string $dificultad, int $recompensa): void
    {
        // INSERT preparado con completada = 0.
        $sql = 'INSERT INTO mision(titulo, dificultad, recompensa, completada)
                    VALUES (?, ?, ?, 0)';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute([$titulo, $dificultad, $recompensa]);
    }

    public function completar(int $id): void
    {
        // UPDATE ... WHERE id = :id AND completada = 0.
        $sql = 'UPDATE mision SET completada = 1 WHERE id = ? AND completada = 0';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute([$id]);
    }

    public function contarPendientes(): int
    {
        return (int) $this->pdo
            ->query('SELECT COUNT(*) AS total FROM mision WHERE completada = 0')
            ->fetchColumn();
    }
}
