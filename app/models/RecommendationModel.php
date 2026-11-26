<?php
declare(strict_types=1);

final class RecommendationModel {
    private static function defaults(): array {
        return [
            ['id'=>1,'fase_objetivo'=>'Menstrual','categoria'=>'Autocuidado','contenido'=>'Descansa lo necesario, mantente hidratada y prioriza actividades suaves si tienes molestias.','fuente'=>'Contenido educativo general - pendiente validación SP-03'],
            ['id'=>2,'fase_objetivo'=>'Folicular','categoria'=>'Bienestar','contenido'=>'Aprovecha la energía creciente para planificar actividades y mantener hábitos saludables.','fuente'=>'Contenido educativo general - pendiente validación SP-03'],
            ['id'=>3,'fase_objetivo'=>'Ovulación','categoria'=>'Bienestar','contenido'=>'Presta atención a señales corporales y mantén hidratación y alimentación balanceada.','fuente'=>'Contenido educativo general - pendiente validación SP-03'],
            ['id'=>4,'fase_objetivo'=>'Lútea','categoria'=>'Autocuidado','contenido'=>'Considera rutinas de relajación, sueño adecuado y reducción de estrés si notas cambios emocionales.','fuente'=>'Contenido educativo general - pendiente validación SP-03'],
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
