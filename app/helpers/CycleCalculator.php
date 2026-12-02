<?php
declare(strict_types=1);

/**
 * Cálculo definido en docs/DECISIONES.md (SP-01 y SP-02).
 * La ovulación y las fases son estimaciones, no un método anticonceptivo ni un diagnóstico.
 */
final class CycleCalculator {
    /** Convención operativa cuando no hay fecha_fin registrada. La fecha registrada siempre gana. */
    public const DEFAULT_PERIOD_DAYS = 5;

    /**
     * Contexto compartido por controladores: ciclos + formulario inicial.
     * Si solo existe el formulario inicial, se usa como ciclo de referencia (SP-01 permite 1 ciclo).
     */
    public static function forUser(int $userId): array {
        $cycles = CycleModel::allByUser($userId);
        $onboarding = OnboardingModel::findByUser($userId);

        if (!$cycles && $onboarding && !empty($onboarding['fecha_ultimo_periodo'])) {
            $cycles = [[
                'id' => null,
                'fecha_inicio' => $onboarding['fecha_ultimo_periodo'],
                'fecha_fin' => null,
                'duracion_dias' => null,
                'duracion_ciclo_dias' => $onboarding['duracion_ciclo_dias'] ?? null,
            ]];
        }

        return ['cycles' => $cycles, 'onboarding' => $onboarding];
    }

    /** Duración efectiva del ciclo: promedio de duraciones registradas y del formulario inicial. */
    public static function cycleLength(array $cycles, ?array $onboarding = null): ?int {
        $values = [];

        foreach ($cycles as $cycle) {
            if (!isset($cycle['duracion_ciclo_dias']) || $cycle['duracion_ciclo_dias'] === '') {
                continue;
            }
            $value = (int)$cycle['duracion_ciclo_dias'];
            if ($value >= 15 && $value <= 60) {
                $values[] = $value;
            }
        }

        if ($onboarding && isset($onboarding['duracion_ciclo_dias']) && $onboarding['duracion_ciclo_dias'] !== '') {
            $value = (int)$onboarding['duracion_ciclo_dias'];
            if ($value >= 15 && $value <= 60) {
                $values[] = $value;
            }
        }

        if (!$values) {
            $starts = [];
            foreach ($cycles as $cycle) {
                if (!empty($cycle['fecha_inicio'])) {
                    $starts[] = new DateTimeImmutable((string)$cycle['fecha_inicio']);
                }
            }
            usort($starts, fn(DateTimeImmutable $a, DateTimeImmutable $b) => $a <=> $b);
            for ($i = 1; $i < count($starts); $i++) {
                $diff = (int)$starts[$i - 1]->diff($starts[$i])->days;
                if ($diff >= 15 && $diff <= 60) {
                    $values[] = $diff;
                }
            }
        }

        if (!$values) {
            return null;
        }

        return (int)round(array_sum($values) / count($values));
    }

    /** Duración efectiva del periodo, en días. */
    public static function periodLength(array $cycles): int {
        $values = [];

        foreach ($cycles as $cycle) {
            if (!empty($cycle['fecha_inicio']) && !empty($cycle['fecha_fin'])) {
                $start = new DateTimeImmutable((string)$cycle['fecha_inicio']);
                $end = new DateTimeImmutable((string)$cycle['fecha_fin']);
                $value = (int)$start->diff($end)->days + 1;
            } elseif (isset($cycle['duracion_dias']) && $cycle['duracion_dias'] !== '') {
                $value = (int)$cycle['duracion_dias'];
            } else {
                continue;
            }

            if ($value >= 1 && $value <= 15) {
                $values[] = $value;
            }
        }

        if (!$values) {
            return self::DEFAULT_PERIOD_DAYS;
        }

        return (int)round(array_sum($values) / count($values));
    }

    /** Ciclo más reciente con fecha de inicio. */
    public static function latestStart(array $cycles): ?array {
        $withStart = array_values(array_filter($cycles, fn($c) => !empty($c['fecha_inicio'])));
        if (!$withStart) {
            return null;
        }
        usort($withStart, fn($a, $b) => strcmp((string)$b['fecha_inicio'], (string)$a['fecha_inicio']));
        return $withStart[0];
    }

    /** Predicción con 1 ciclo registrado siempre que haya duración conocida. */
    public static function prediction(array $cycles, ?array $onboarding = null): ?array {
        $latest = self::latestStart($cycles);
        if (!$latest) {
            return null;
        }

        $length = self::cycleLength($cycles, $onboarding);
        if ($length === null) {
            return null;
        }

        $start = new DateTimeImmutable((string)$latest['fecha_inicio']);
        $next = $start->modify('+' . $length . ' days');
        $ovulation = $next->modify('-14 days');

        return [
            'fecha_proximo_periodo' => $next->format('Y-m-d'),
            'fecha_ovulacion' => $ovulation->format('Y-m-d'),
            'ventana_fertil_inicio' => $ovulation->modify('-3 days')->format('Y-m-d'),
            'ventana_fertil_fin' => $ovulation->modify('+1 day')->format('Y-m-d'),
            'duracion_ciclo_dias' => $length,
            'metodo' => 'promedio_ciclos_registrados_ovulacion_menos_14',
        ];
    }

    /**
     * Fase estimada para una fecha concreta.
     *
     * $projectAdjacent = true permite estimar un ciclo completo antes del primer
     * registro y uno después del último. El calendario lo usa para no dejar vacíos
     * los meses inmediatamente anterior y posterior.
     */
    public static function phaseAt(string $date, array $cycles, ?array $onboarding = null, bool $projectAdjacent = false): ?string {
        $target = new DateTimeImmutable($date);

        // Periodos registrados reales: si la fecha cae en un rango inicio-fin, es Menstrual.
        foreach ($cycles as $cycle) {
            if (empty($cycle['fecha_inicio']) || empty($cycle['fecha_fin'])) {
                continue;
            }
            $start = new DateTimeImmutable((string)$cycle['fecha_inicio']);
            $end = new DateTimeImmutable((string)$cycle['fecha_fin']);
            if ($target >= $start && $target <= $end) {
                return 'Menstrual';
            }
        }

        $length = self::cycleLength($cycles, $onboarding);
        if ($length === null || $length < 1) {
            return null;
        }

        $starts = [];
        foreach ($cycles as $cycle) {
            if (!empty($cycle['fecha_inicio'])) {
                $starts[] = new DateTimeImmutable((string)$cycle['fecha_inicio']);
            }
        }
        if (!$starts) {
            return null;
        }
        usort($starts, fn(DateTimeImmutable $a, DateTimeImmutable $b) => $a <=> $b);

        $earliestStart = $starts[0];
        $latestStart = $starts[count($starts) - 1];
        $referenceStart = null;

        foreach ($starts as $start) {
            if ($start <= $target) {
                $referenceStart = $start;
            }
        }

        // Antes del primer registro: estimar el ciclo anterior completo.
        if (!$referenceStart) {
            if (!$projectAdjacent) {
                return null;
            }
            $previousStart = $earliestStart->modify('-' . $length . ' days');
            if ($target < $previousStart) {
                return null;
            }
            $dayInCycle = (int)$previousStart->diff($target)->days + 1;
            return self::phaseForDay($dayInCycle, $length, self::periodLength($cycles));
        }

        // Después del último registro: estimar el ciclo siguiente completo.
        if ($projectAdjacent && $referenceStart == $latestStart) {
            $nextStart = $latestStart->modify('+' . $length . ' days');
            if ($target >= $nextStart) {
                if ($target >= $nextStart->modify('+' . $length . ' days')) {
                    return null;
                }
                $dayInCycle = (int)$nextStart->diff($target)->days + 1;
                return self::phaseForDay($dayInCycle, $length, self::periodLength($cycles));
            }
        }

        $diff = (int)$referenceStart->diff($target)->days;
        $dayInCycle = ($diff % $length) + 1;
        $periodDays = self::periodLength($cycles);

        // Meses posteriores sin ciclo siguiente registrado: sin proyección adyacente,
        // solo se marca la ventana estimada del próximo periodo.
        $nextStart = $referenceStart->modify('+' . $length . ' days');
        $hasRecordedNextCycle = false;
        foreach ($starts as $start) {
            if ($start > $referenceStart) {
                $hasRecordedNextCycle = true;
                break;
            }
        }
        if (!$projectAdjacent && !$hasRecordedNextCycle && $target >= $nextStart) {
            $predictedEnd = $nextStart->modify('+' . ($periodDays - 1) . ' days');
            if ($target <= $predictedEnd) {
                return 'Menstrual';
            }
            return null;
        }

        return self::phaseForDay($dayInCycle, $length, $periodDays);
    }

    /** Fase según el día del ciclo (1 = primer día de sangrado). */
    private static function phaseForDay(int $dayInCycle, int $length, int $periodDays): string {
        // Día 1 = inicio del ciclo; el periodo siguiente cae en el día length+1.
        // 14 días antes de esa fecha => día (length+1-14) = length-13.
        $ovulationDay = max($periodDays + 1, $length - 13);

        if ($dayInCycle <= $periodDays) {
            return 'Menstrual';
        }
        if ($dayInCycle < $ovulationDay) {
            return 'Folicular';
        }
        if ($dayInCycle === $ovulationDay) {
            return 'Ovulación';
        }

        return 'Lútea';
    }

    /** Mapa día => fase para el mes indicado, listo para el calendario. Incluye un ciclo estimado antes y después. */
    public static function phaseMap(array $cycles, ?array $onboarding, int $year, int $month): array {
        $daysInMonth = (int)date('t', mktime(0, 0, 0, $month, 1, $year));
        $map = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $phase = self::phaseAt($date, $cycles, $onboarding, true);
            if ($phase !== null) {
                $map[$day] = $phase;
            }
        }

        return $map;
    }
}
