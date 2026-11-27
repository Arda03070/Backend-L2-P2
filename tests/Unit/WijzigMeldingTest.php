<?php

namespace Tests\Unit;

use App\Support\WijzigMelding;
use PHPUnit\Framework\TestCase;

class WijzigMeldingTest extends TestCase
{
    public function test_mislukte_wijziging_geeft_de_technische_storing(): void
    {
        $melding = new WijzigMelding;

        $this->assertSame(WijzigMelding::GELUKT, $melding->tekst(true));
        $this->assertSame(
            'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens',
            $melding->tekst(false),
        );
    }
}
