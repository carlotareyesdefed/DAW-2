<?php

declare(strict_types=1);

class ResenaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarVideojuegos(): array
    {
        //SELECT id, titulo, plataforma; ORDER BY titulo ASC.
        return $this->pdo
            ->query('SELECT id, titulo, plataforma FROM videojuego ORDER BY titulo ASC')
            ->fetchAll();
    }

    public function listarResenas(?string $plataforma): array
    {
        //INNER JOIN resena/videojuego; ORDER BY resena.id DESC.
        // Si hay filtro, WHERE videojuego.plataforma = ? y execute([$plataforma]).
        if ($plataforma === null) {
            $sql = 'SELECT r.id, r.autor, r.nota, r.comentario, v.titulo, v.plataforma
                FROM resena AS r
                INNER JOIN videojuego AS v ON r.videojuego_id = v.id
                ORDER BY r.id DESC';

            $sentencia = $this->pdo->prepare($sql);
            $sentencia->execute();

        } else {
            $sql = 'SELECT r.id, r.autor, r.nota, r.comentario, v.titulo, v.plataforma
                FROM resena AS r
                INNER JOIN videojuego AS v ON r.videojuego_id = v.id WHERE v.plataforma = ?
                ORDER BY r.id DESC';

            $sentencia = $this->pdo->prepare($sql);
            $sentencia->execute([$plataforma]);
        }

        return $sentencia->fetchAll();
    }

    public function guardar(int $videojuegoId, string $autor, int $nota, string $comentario): bool
    {
        // SELECT para comprobar que existe el videojuego.
        $sql = 'SELECT id FROM videojuego WHERE id = ?';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute([$videojuegoId]);
        $videojuego = $sentencia->fetch();

        // Comprobar si existe.
        if ($videojuego === false) {
            return false;
        }

        //si existe, INSERT preparado y return true.
        $sql = 'INSERT INTO resena(videojuego_id, autor, nota, comentario)
                    VALUES (?, ?, ?, ?)';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute([$videojuegoId, $autor, $nota, $comentario]);

        return true;
    }
}