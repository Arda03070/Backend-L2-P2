<?php

namespace App\Services;

use App\Support\Paginering;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOStatement;
use RuntimeException;
use stdClass;

// MVC: MODEL-laag. Alle SQL voor het allergeenoverzicht loopt via PDO.
class AllergeenPdoRepository
{
    public function __construct(private Paginering $paginering) {}

    /**
     * @return list<stdClass>
     */
    public function keuzelijst(): array
    {
        return $this->fetchAll('CALL sp_GetAllergenen()');
    }

    public function bestaat(int $allergeenId): bool
    {
        foreach ($this->keuzelijst() as $allergeen) {
            if ((int) $allergeen->Id === $allergeenId) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{
     *     producten: list<stdClass>,
     *     pagina: int,
     *     aantalPaginas: int,
     *     totaal: int,
     *     van: int,
     *     tot: int
     * }
     */
    public function overzicht(?int $allergeenId, int $pagina): array
    {
        $totaal = $this->totaalProducten($allergeenId);
        $aantalPaginas = $this->paginering->aantalPaginas($totaal);
        $huidige = $this->paginering->huidigePagina($pagina, $aantalPaginas);
        $offset = $this->paginering->offset($huidige);

        $rijen = $this->fetchAll(
            'CALL sp_GetProductenMetAllergenen(?, ?, ?)',
            [$allergeenId, Paginering::PER_PAGINA, $offset],
        );

        return [
            'producten' => $rijen,
            'pagina' => $huidige,
            'aantalPaginas' => $aantalPaginas,
            'totaal' => $totaal,
            'van' => $totaal === 0 ? 0 : $offset + 1,
            'tot' => min($offset + count($rijen), $totaal),
        ];
    }

    public function product(int $id): ?stdClass
    {
        return $this->fetchAll('CALL sp_GetProduct(?)', [$id])[0] ?? null;
    }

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
    public function leveranciersVanProduct(int $productId, int $pagina): array
    {
        $totaal = $this->totaalLeveranciers($productId);
        $aantalPaginas = $this->paginering->aantalPaginas($totaal);
        $huidige = $this->paginering->huidigePagina($pagina, $aantalPaginas);
        $offset = $this->paginering->offset($huidige);

        $rijen = $this->fetchAll(
            'CALL sp_GetLeveranciersBijProduct(?, ?, ?)',
            [$productId, Paginering::PER_PAGINA, $offset],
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

    private function totaalProducten(?int $allergeenId): int
    {
        $rij = $this->fetchAll('CALL sp_TelProductenMetAllergenen(?)', [$allergeenId])[0] ?? null;

        return (int) ($rij->Totaal ?? 0);
    }

    private function totaalLeveranciers(int $productId): int
    {
        $rij = $this->fetchAll('CALL sp_TelLeveranciersBijProduct(?)', [$productId])[0] ?? null;

        return (int) ($rij->Totaal ?? 0);
    }

    /**
     * @param  list<mixed>  $parameters
     * @return list<stdClass>
     */
    private function fetchAll(string $sql, array $parameters = []): array
    {
        $statement = $this->pdo()->prepare($sql);

        if (! $statement instanceof PDOStatement) {
            throw new RuntimeException('De stored procedure kon niet worden voorbereid.');
        }

        foreach ($parameters as $index => $value) {
            if ($value === null) {
                $statement->bindValue($index + 1, null, PDO::PARAM_NULL);
            } elseif (is_int($value)) {
                $statement->bindValue($index + 1, $value, PDO::PARAM_INT);
            } else {
                $statement->bindValue($index + 1, $value, PDO::PARAM_STR);
            }
        }

        $statement->execute();
        $rows = $statement->fetchAll(PDO::FETCH_OBJ);
        $statement->closeCursor();

        return $rows;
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
