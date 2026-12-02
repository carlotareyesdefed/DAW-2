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
        if ($juego === 'todos' || $juego === null) {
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
        // INSERT preparado; utilizar :alias, :juego y :puntos.
        $juegos = ['Nebula Run', 'Kart Turbo', 'Dungeon Bits'];
        $alias = trim($alias);
        $juego = trim($juego);

        if (
            $alias === '' || strlen($alias) < 2 || strlen($alias) > 24 || $juego === '' || !in_array($juego, $juegos, true) || filter_var(
                $puntos,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 0, 'max_range' => 99999]]
            ) === false
        ) {
            throw new InvalidArgumentException('Comprueba los datos de la partida.');
        }

        $sql = 'INSERT INTO partida(alias_jugador, juego, puntos) VALUES (?, ?, ?)';
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute([$alias, $juego, $puntos]);

    }
}