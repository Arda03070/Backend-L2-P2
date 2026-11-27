<?php

namespace App\Support;

// Berekent LIMIT en OFFSET voor de stored procedure.
// Het overzicht toont nooit meer dan 4 leveranciers per pagina.
class Paginering
{
    public const PER_PAGINA = 4;

    public function offset(int $pagina): int
    {
        return (max(1, $pagina) - 1) * self::PER_PAGINA;
    }

    public function aantalPaginas(int $totaal): int
    {
        if ($totaal <= 0) {
            return 1;
        }

        return (int) ceil($totaal / self::PER_PAGINA);
    }

    public function huidigePagina(int $gevraagd, int $aantalPaginas): int
    {
        if ($aantalPaginas < 1) {
            return 1;
        }

        return min(max(1, $gevraagd), $aantalPaginas);
    }
}
