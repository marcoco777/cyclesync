<?php
declare(strict_types=1);

/** Explicaciones educativas definidas en docs/DECISIONES.md (SP-03). Fuentes oficiales verificadas. */
final class PhaseInfo {
    public static function get(?string $phase): ?array {
        if ($phase === null) {
            return null;
        }
        return self::all()[$phase] ?? null;
    }

    public static function all(): array {
        $oms = 'OMS - Salud menstrual';
        $omsUrl = 'https://www.who.int/news-room/fact-sheets/detail/menstrual-health';
        $cdc = 'CDC - Métodos basados en el conocimiento de la fertilidad';
        $cdcUrl = 'https://www.cdc.gov/contraception/about/';
        $minsalud = 'MinSalud Colombia - Estrategia de salud y cuidado menstrual';
        $minsaludUrl = 'https://www.minsalud.gov.co/sites/rid/Lists/BibliotecaDigital/RIDE/VS/PP/estrategia-intersectorial-salud-cuidado-menstrual.pdf';

        return [
            'Menstrual' => [
                'explicacion' => 'Al final del ciclo, si no hay embarazo, el cuerpo elimina la sangre y el tejido del revestimiento del útero. Puede acompañarse de cólicos, dolor de cabeza o cambios de ánimo. Si el dolor es intenso, el sangrado es muy abundante o afecta tu rutina, conviene buscar valoración de salud.',
                'fuente' => $oms,
                'url' => $omsUrl,
            ],
            'Folicular' => [
                'explicacion' => 'El ciclo se cuenta desde el primer día de sangrado y está regulado por hormonas. En la primera mitad, el revestimiento del útero se engrosa y un óvulo madura en el ovario.',
                'fuente' => $oms,
                'url' => $omsUrl,
            ],
            'Ovulación' => [
                'explicacion' => 'Alrededor de la mitad del ciclo se libera un óvulo de un ovario. El momento puede variar entre personas y esta estimación no es un método anticonceptivo ni sustituye una valoración médica.',
                'fuente' => $cdc,
                'url' => $cdcUrl,
            ],
            'Lútea' => [
                'explicacion' => 'Después de la ovulación, el cuerpo se prepara para un posible embarazo. Si no lo hay, los niveles hormonales bajan y comienza un nuevo ciclo con sangrado menstrual.',
                'fuente' => $oms,
                'url' => $omsUrl,
            ],
            'Cuidado menstrual' => [
                'explicacion' => 'La higiene menstrual incluye acceder a materiales adecuados, agua, saneamiento y espacios seguros, además de recibir información clara y oportuna sin estigma.',
                'fuente' => $minsalud,
                'url' => $minsaludUrl,
            ],
        ];
    }
}
