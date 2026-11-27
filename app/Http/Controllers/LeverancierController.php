<?php

namespace App\Http\Controllers;

use App\Http\Requests\WijzigLeverancierRequest;
use App\Services\LeverancierPdoRepository;
use App\Support\WijzigMelding;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PDOException;

// MVC: CONTROLLER. Geen SQL in deze class.
class LeverancierController extends Controller
{
    public function __construct(
        private LeverancierPdoRepository $leveranciers,
        private WijzigMelding $meldingen,
    ) {}

    public function index(Request $request): View
    {
        return view('leveranciers.index', $this->leveranciers->overzicht(
            (int) $request->query('page', 1),
        ));
    }

    public function show(int $leverancier): View
    {
        return view('leveranciers.show', [
            'leverancier' => $this->zoek($leverancier),
        ]);
    }

    public function edit(int $leverancier): View
    {
        return view('leveranciers.edit', [
            'leverancier' => $this->zoek($leverancier),
        ]);
    }

    public function update(WijzigLeverancierRequest $request, int $leverancier): RedirectResponse
    {
        $this->zoek($leverancier);

        try {
            $this->leveranciers->wijzig($leverancier, $request->validated());
            $gelukt = true;
        } catch (PDOException $exception) {
            report($exception);
            $gelukt = false;
        }

        return redirect()
            ->route('leveranciers.melding', $leverancier)
            ->with('melding', $this->meldingen->tekst($gelukt))
            ->with('gelukt', $gelukt);
    }

    public function melding(Request $request, int $leverancier): View|RedirectResponse
    {
        $this->zoek($leverancier);

        $melding = $request->session()->get('melding');

        if (! is_string($melding) || $melding === '') {
            return redirect()->route('leveranciers.show', $leverancier);
        }

        return view('leveranciers.melding', [
            'melding' => $melding,
            'gelukt' => (bool) $request->session()->get('gelukt', false),
            'leverancierId' => $leverancier,
        ]);
    }

    private function zoek(int $id): object
    {
        $leverancier = $this->leveranciers->details($id);

        if ($leverancier === null) {
            abort(404);
        }

        return $leverancier;
    }
}
