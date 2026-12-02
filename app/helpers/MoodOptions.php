<?php
declare(strict_types=1);

/**
 * Estados de ánimo disponibles en el diario.
 *
 * La lista parte de las emociones básicas de Ekman y de la rueda de Plutchik,
 * adaptada a estados de ánimo cotidianos útiles para el seguimiento del ciclo.
 * No es un instrumento clínico ni sustituye una valoración profesional.
 */
final class MoodOptions {
    private const OPTIONS = [
        'Agradecida',
        'Alegre',
        'Ansiosa',
        'Cansada',
        'Con niebla mental',
        'Enojada',
        'Irritable',
        'Motivada',
        'Neutral',
        'Sensible',
        'Tranquila',
        'Triste',
    ];

    public static function all(): array {
        return self::OPTIONS;
    }

    public static function isValid(string $value): bool {
        return in_array($value, self::OPTIONS, true);
    }
}
