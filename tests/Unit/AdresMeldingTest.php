<?php

namespace Tests\Unit;

use App\Support\AdresMelding;
use PHPUnit\Framework\TestCase;

class AdresMeldingTest extends TestCase
{
    public function test_een_ontbrekend_adres_geeft_de_afgesproken_mededeling(): void
    {
        $melding = new AdresMelding;

        $this->assertSame(
            'Er is zijn geen adresgegevens bekent',
            $melding->tekst(null),
        );
        $this->assertSame(AdresMelding::GEEN_ADRES, $melding->tekst('   '));
    }

    public function test_een_bekend_adres_geeft_geen_mededeling(): void
    {
        $melding = new AdresMelding;

        $this->assertNull($melding->tekst('Leon van Bonstraat'));
    }
}
