CREATE TABLE libro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    disponible BOOLEAN NOT NULL DEFAULT TRUE
);

INSERT INTO
    libro (titulo, autor, disponible)
VALUES (
        'Don Quijote',
        'Miguel de Cervantes',
        1
    ),
    (
        'La metamorfosis',
        'Franz Kafka',
        0
    ),
    (
        'El principito',
        'Antoine de Saint-Exupery',
        1
    );