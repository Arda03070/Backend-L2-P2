<x-jamin-layout title="Overzicht leverancier gegevens">
    <h1>Overzicht leverancier gegevens</h1>
    <p class="intro">{{ $product->Naam }}</p>

    @forelse ($leveranciers as $leverancier)
        @php($geenAdres = $adressen->tekst($leverancier->Straat))
        <dl>
            <dt>Naam</dt>
            <dd>{{ $leverancier->Naam }}</dd>
            <dt>Contactpersoon</dt>
            <dd>{{ $leverancier->ContactPersoon }}</dd>
            <dt>Leveranciernummer</dt>
            <dd>{{ $leverancier->LeverancierNummer }}</dd>
            <dt>Mobiel</dt>
            <dd>{{ $leverancier->Mobiel }}</dd>
            @if ($geenAdres)
                <dt>Adres</dt>
                <dd>{{ $geenAdres }}</dd>
            @else
                <dt>Straatnaam</dt>
                <dd>{{ $leverancier->Straat }}</dd>
                <dt>Huisnummer</dt>
                <dd>{{ $leverancier->Huisnummer }}</dd>
                <dt>Postcode</dt>
                <dd>{{ $leverancier->Postcode }}</dd>
                <dt>Stad</dt>
                <dd>{{ $leverancier->Stad }}</dd>
            @endif
        </dl>
    @empty
        <p>Er is geen leverancier bekend voor dit product.</p>
    @endforelse

    @if ($aantalPaginas > 1)
        <nav class="paginas" aria-label="Paginering">
            @if ($pagina > 1)
                <a href="{{ route('allergenen.leverancier', ['product' => $product->Id, 'page' => $pagina - 1]) }}">Vorige</a>
            @else
                <span>Vorige</span>
            @endif

            @for ($nummer = 1; $nummer <= $aantalPaginas; $nummer++)
                <a
                    href="{{ route('allergenen.leverancier', ['product' => $product->Id, 'page' => $nummer]) }}"
                    @class(['actief' => $nummer === $pagina])
                >{{ $nummer }}</a>
            @endfor

            @if ($pagina < $aantalPaginas)
                <a href="{{ route('allergenen.leverancier', ['product' => $product->Id, 'page' => $pagina + 1]) }}">Volgende</a>
            @else
                <span>Volgende</span>
            @endif
        </nav>
    @endif

    <div class="acties">
        <a class="knop secundair" href="{{ route('allergenen.index') }}">Terug naar overzicht</a>
    </div>
</x-jamin-layout>
