<?php
declare(strict_types=1);

final class Validator {
    public static function required(string $value): bool {
        return trim($value) !== '';
    }

    public static function email(string $value): bool {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function date(string $value): bool {
        $d = DateTime::createFromFormat('Y-m-d', $value);
        return $d && $d->format('Y-m-d') === $value;
    }

    /** Indica si una fecha válida (Y-m-d) es posterior a hoy. */
    public static function isFutureDate(string $value): bool {
        return self::date($value) && $value > date('Y-m-d');
    }

    public static function intRange(mixed $value, int $min, int $max): bool {
        if (!is_numeric($value)) return false;
        $n = (int)$value;
        return $n >= $min && $n <= $max;
    }
}
