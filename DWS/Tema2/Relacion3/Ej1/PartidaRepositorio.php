<?php

declare(strict_types=1);

class PartidaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $juego): array
    {
        if ($juego === null) {
            $sql = 'SELECT * FROM partida ORDER BY puntos DESC, id DESC LIMIT 10';

            $sentencia = $this->pdo->prepare($sql);
            $sentencia->execute();

        } else {
            $sql = 'SELECT * FROM partida WHERE juego = ? ORDER BY puntos DESC, id DESC LIMIT 10';

            $sentencia = $this->pdo->prepare($sql);
            $sentencia->execute([$juego]);
        }

        return $sentencia->fetchAll();
    }

    public function guardar(string $alias, string $juego, int $puntos): void
    {
        $sql = 'INSERT INTO partida(alias_jugador, juego, puntos) VALUES (:alias, :juego, :puntos)';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute([
            'alias' => $alias,
            'juego' => $juego,
            'puntos' => $puntos
        ]);

    }
}