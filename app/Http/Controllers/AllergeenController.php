<?php

namespace App\Http\Controllers;

use App\Services\AllergeenPdoRepository;
use App\Support\AdresMelding;
use Illuminate\Http\Request;
use Illuminate\View\View;

// MVC: CONTROLLER. Geen SQL in deze class.
class AllergeenController extends Controller
{
    public function __construct(
        private AllergeenPdoRepository $allergenen,
        private AdresMelding $adressen,
    ) {}

    public function index(Request $request): View
    {
        $gekozen = $this->gekozenAllergeen($request->query('allergeen'));

        return view('allergenen.index', [
            ...$this->allergenen->overzicht($gekozen['id'], (int) $request->query('page', 1)),
            'allergenen' => $this->allergenen->keuzelijst(),
            'gekozen' => $gekozen['id'],
            'fout' => $gekozen['fout'],
        ]);
    }

    public function leverancier(Request $request, int $product): View
    {
        $gevonden = $this->allergenen->product($product);

        if ($gevonden === null) {
            abort(404);
        }

        $overzicht = $this->allergenen->leveranciersVanProduct(
            $product,
            (int) $request->query('page', 1),
        );

        return view('allergenen.leverancier', [
            ...$overzicht,
            'product' => $gevonden,
            'adressen' => $this->adressen,
        ]);
    }

    /**
     * @return array{id: int|null, fout: string|null}
     */
    private function gekozenAllergeen(mixed $waarde): array
    {
        if ($waarde === null || $waarde === '') {
            return ['id' => null, 'fout' => null];
        }

        if (! is_string($waarde) && ! is_int($waarde)) {
            return ['id' => null, 'fout' => 'Kies een allergeen uit de lijst.'];
        }

        $tekst = (string) $waarde;

        if (! ctype_digit($tekst) || (int) $tekst < 1) {
            return ['id' => null, 'fout' => 'Kies een allergeen uit de lijst.'];
        }

        $id = (int) $tekst;

        if (! $this->allergenen->bestaat($id)) {
            return ['id' => null, 'fout' => 'Het gekozen allergeen bestaat niet.'];
        }

        return ['id' => $id, 'fout' => null];
    }
}
