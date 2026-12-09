<?php

namespace App\Support;

// Scenario 3 gebruikt deze zin letterlijk, inclusief de formulering uit de opdracht.
class AdresMelding
{
    public const GEEN_ADRES = 'Er is zijn geen adresgegevens bekent';

    public function tekst(?string $straat): ?string
    {
        if ($straat === null || trim($straat) === '') {
            return self::GEEN_ADRES;
        }

        return null;
    }
}
