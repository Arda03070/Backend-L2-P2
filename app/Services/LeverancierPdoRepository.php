<?php

namespace App\Services;

use App\Support\Paginering;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOStatement;
use RuntimeException;
use stdClass;

// MVC: MODEL-laag. Alle SQL loopt via PDO en stored procedures.
class LeverancierPdoRepository
{
    public function __construct(private Paginering $paginering) {}

    /**
     * @return array{
     *     leveranciers: list<stdClass>,
     *     pagina: int,
     *     aantalPaginas: int,
     *     totaal: int,
     *     van: int,
     *     tot: int
     * }
     */
    public function overzicht(int $pagina): array
    {
        $totaal = $this->totaal();
        $aantalPaginas = $this->paginering->aantalPaginas($totaal);
        $huidige = $this->paginering->huidigePagina($pagina, $aantalPaginas);
        $offset = $this->paginering->offset($huidige);

        $rijen = $this->fetchAll(
            'CALL sp_GetLeveranciersOverzicht(?, ?)',
            [Paginering::PER_PAGINA, $offset],
        );

        return [
            'leveranciers' => $rijen,
            'pagina' => $huidige,
            'aantalPaginas' => $aantalPaginas,
            'totaal' => $totaal,
            'van' => $totaal === 0 ? 0 : $offset + 1,
            'tot' => min($offset + count($rijen), $totaal),
        ];
    }

    public function details(int $id): ?stdClass
    {
        return $this->fetchAll('CALL sp_GetLeverancierDetails(?)', [$id])[0] ?? null;
    }

    /**
     * @param  array{
     *     naam: string,
     *     contactpersoon: string,
     *     leveranciernummer: string,
     *     mobiel: string,
     *     straat: string,
     *     huisnummer: string,
     *     postcode: string,
     *     stad: string
     * }  $gegevens
     */
    public function wijzig(int $id, array $gegevens): void
    {
        $this->uitvoeren(
            'CALL sp_WijzigLeverancier(?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $id,
                $gegevens['naam'],
                $gegevens['contactpersoon'],
                $gegevens['leveranciernummer'],
                $gegevens['mobiel'],
                $gegevens['straat'],
                $gegevens['huisnummer'],
                $gegevens['postcode'],
                $gegevens['stad'],
            ],
        );
    }

    private function totaal(): int
    {
        $rij = $this->fetchAll('CALL sp_TelLeveranciers()')[0] ?? null;

        return (int) ($rij->Totaal ?? 0);
    }

    /**
     * @param  list<mixed>  $parameters
     * @return list<stdClass>
     */
    private function fetchAll(string $sql, array $parameters = []): array
    {
        $statement = $this->statement($sql, $parameters);
        $rows = $statement->fetchAll(PDO::FETCH_OBJ);
        $statement->closeCursor();

        return $rows;
    }

    /**
     * @param  list<mixed>  $parameters
     */
    private function uitvoeren(string $sql, array $parameters = []): void
    {
        $statement = $this->statement($sql, $parameters);
        $statement->closeCursor();
    }

    /**
     * @param  list<mixed>  $parameters
     */
    private function statement(string $sql, array $parameters): PDOStatement
    {
        $statement = $this->pdo()->prepare($sql);

        if (! $statement instanceof PDOStatement) {
            throw new RuntimeException('De stored procedure kon niet worden voorbereid.');
        }

        foreach ($parameters as $index => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $statement->bindValue($index + 1, $value, $type);
        }

        $statement->execute();

        return $statement;
    }

    private function pdo(): PDO
    {
        $pdo = DB::connection()->getPdo();

        if (! $pdo instanceof PDO) {
            throw new RuntimeException('Er is geen PDO-verbinding met MySQL.');
        }

        return $pdo;
    }
}
