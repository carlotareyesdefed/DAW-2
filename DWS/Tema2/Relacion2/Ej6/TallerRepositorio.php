<?php
declare(strict_types=1);

class TallerRepositorio
{
    public function __construct(private PDO $pdo)
    {
    }

    public function listarTalleres(): array
    {
        $talleres = $this->pdo
            ->query('SELECT id, titulo, plazas FROM taller')
            ->fetchAll();

        $inscripciones = $this->pdo
            ->query('SELECT estado, taller_id FROM inscripcion')
            ->fetchAll();

        $resultado = [];

        foreach ($talleres as $taller) {
            $confirmadas = 0;
            $espera = 0;

            foreach ($inscripciones as $inscripcion) {

                if ($taller['id'] === $inscripcion['taller_id']) {
                    if ($inscripcion['estado'] === 'confirmada') {
                        $confirmadas++;
                    } else {
                        $espera++;
                    }
                }
            }

            $taller['confirmadas'] = $confirmadas;
            $taller['espera'] = $espera;
            $resultado[] = $taller;
        }

        return $resultado;
    }

    public function listarInscripciones(): array
    {
        // Completa la consulta con INNER JOIN.
        return $this->pdo
            ->query('SELECT i.id, t.titulo, i.nombre, i.email, i.estado, i.taller_id
                FROM taller AS t
                INNER JOIN inscripcion AS i ON t.id = i.taller_id
                ORDER BY t.titulo, i.id;')
            ->fetchAll();
    }

    public function inscribir(int $tallerId, string $nombre, string $email): string
    {
        // Comprueba los datos y devuelve confirmada o espera.
        $nombre = trim($nombre);
        $email = trim($email);

        if (
            $tallerId < 1 || $nombre === '' ||
            filter_var($email, FILTER_VALIDATE_EMAIL) === false
        ) {

            throw new InvalidArgumentException(
                'Id, nombre o email no válidos.'
            );
        }

        $inscripciones = $this->listarInscripciones();
        $talleres = $this->listarTalleres();

        foreach ($inscripciones as $inscripcion) {
            if ($inscripcion['taller_id'] === $tallerId && $inscripcion['email'] === $email) {
                throw new InvalidArgumentException('No puede haber dos inscripciones con el mismo correo.');
            }
        }

        foreach ($talleres as $taller) {
            if ($taller['id'] === $tallerId) {

                if ($taller['confirmadas'] < $taller['plazas']) {
                    $estado = 'confirmada';
                } else {
                    $estado = 'espera';
                }

                $sql = 'INSERT INTO inscripcion(taller_id, nombre, email, estado)
                    VALUES (?, ?, ?, ?)';

                $sentencia = $this->pdo->prepare($sql);
                $sentencia->execute([$tallerId, $nombre, $email, $estado]);

                return $estado;
            }
        }

        throw new InvalidArgumentException('Id del taller incorrecto');
    }

    public function cancelar(int $inscripcionId): bool
    {
        if ($inscripcionId < 1) {
            throw new InvalidArgumentException('Id no válido.');
        }

        // Buscar la inscripción.
        $sql = 'SELECT id, taller_id, estado FROM inscripcion WHERE id = ?';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute([$inscripcionId]);
        $inscripcion = $sentencia->fetch();

        // Comprobar si existe.
        if ($inscripcion === false) {
            return false;
        }

        // Eliminar la inscripción.
        $sentencia = $this->pdo->prepare('DELETE FROM inscripcion WHERE id = ?');
        $sentencia->execute([$inscripcionId]);

        // Si estaba confirmada, cubrir la plaza libre.
        if ($inscripcion['estado'] === 'confirmada') {

            $sql = "SELECT id FROM inscripcion WHERE estado = 'espera' AND taller_id = ? ORDER BY id LIMIT 1";

            $sentencia = $this->pdo->prepare($sql);
            $sentencia->execute([$inscripcion['taller_id']]);

            $confirmada = $sentencia->fetch();

            if ($confirmada !== false) {

                $sentencia = $this->pdo->prepare("UPDATE inscripcion SET estado = 'confirmada' WHERE id = ?");
                $sentencia->execute([$confirmada['id']]);
            }
        }

        return true;
    }
}