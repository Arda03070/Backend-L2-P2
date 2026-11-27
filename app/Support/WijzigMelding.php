<?php

namespace App\Support;

// Teksten uit scenario 1 en scenario 2 van user story Wijzigen leverancier.
class WijzigMelding
{
    public const GELUKT = 'De wijzigingen zijn doorgevoerd';

    public const TECHNISCH = 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens';

    public function tekst(bool $gelukt): string
    {
        return $gelukt ? self::GELUKT : self::TECHNISCH;
    }
}
