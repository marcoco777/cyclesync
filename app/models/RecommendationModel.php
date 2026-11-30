<?php
declare(strict_types=1);

final class RecommendationModel {
    /** Contenido general con fuentes oficiales (SP-03). No constituye diagnóstico. */
    private static function defaults(): array {
        $oms = 'https://www.who.int/news-room/fact-sheets/detail/menstrual-health';
        $minsalud = 'https://www.minsalud.gov.co/sites/rid/Lists/BibliotecaDigital/RIDE/VS/PP/estrategia-intersectorial-salud-cuidado-menstrual.pdf';
        $cdc = 'https://www.cdc.gov/contraception/about/';

        return [
            ['id'=>1,'fase_objetivo'=>'Menstrual','categoria'=>'Autocuidado','contenido'=>'Usa materiales menstruales que te resulten cómodos y mantén hábitos de higiene con agua y jabón. Si el dolor es intenso, el sangrado es muy abundante o afecta tu rutina, busca valoración de salud.','fuente'=>$minsalud],
            ['id'=>2,'fase_objetivo'=>'Folicular','categoria'=>'Bienestar','contenido'=>'El ciclo está regulado por hormonas y cada persona lo vive de forma distinta. Mantener hábitos regulares de sueño, alimentación y movimiento puede ayudarte a sentirte bien.','fuente'=>$oms],
            ['id'=>3,'fase_objetivo'=>'Ovulación','categoria'=>'Bienestar','contenido'=>'Los días fértiles pueden variar entre personas: esta estimación no es un método anticonceptivo. Si deseas evitar un embarazo, consulta opciones de anticoncepción con personal de salud.','fuente'=>$cdc],
            ['id'=>4,'fase_objetivo'=>'Lútea','categoria'=>'Autocuidado','contenido'=>'Presta atención a cambios de ánimo o malestares. Si son intensos o interfieren con tus actividades, coméntalo con un profesional de salud. Mantener rutinas de sueño y movimiento puede ser útil.','fuente'=>$oms],
        ];
    }

    public static function forPhase(?string $phase): array {
        if (Database::isDemo()) {
            $items = self::defaults();
            if ($phase === null) return $items;
            return array_values(array_filter($items, fn($r)=>$r['fase_objetivo']===$phase));
        }
        $stmt = Database::connection()->prepare('SELECT * FROM recomendaciones WHERE usuaria_id IS NULL AND (fase_objetivo = ? OR ? IS NULL) ORDER BY id ASC LIMIT 10');
        $stmt->execute([$phase, $phase]);
        return $stmt->fetchAll();
    }

    public static function allGeneral(): array {
        if (Database::isDemo()) return self::defaults();
        $stmt = Database::connection()->query('SELECT * FROM recomendaciones WHERE usuaria_id IS NULL ORDER BY fase_objetivo, id ASC');
        return $stmt->fetchAll();
    }
}
