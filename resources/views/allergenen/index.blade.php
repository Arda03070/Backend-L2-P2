<x-jamin-layout title="Overzicht Allergenen">
    <h1>Overzicht Allergenen</h1>
    <p class="intro">
        Producten {{ $van }} t/m {{ $tot }} van {{ $totaal }}.
        Maximaal 4 producten per pagina, gesorteerd op productnaam.
    </p>

    @if ($fout)
        <div class="fouten">{{ $fout }}</div>
    @endif

    <form class="filter" method="GET" action="{{ route('allergenen.index') }}">
        <div>
            <label for="allergeen">Allergeen</label>
            <select id="allergeen" name="allergeen">
                <option value="">Alle allergenen</option>
                @foreach ($allergenen as $allergeen)
                    <option value="{{ $allergeen->Id }}" @selected((int) $allergeen->Id === $gekozen)>
                        {{ $allergeen->Naam }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit">Maak selectie</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Naam product</th>
                <th>Allergenen</th>
                <th>Info</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($producten as $product)
                <tr>
                    <td>{{ $product->Naam }}</td>
                    <td>{{ $product->Allergenen }}</td>
                    <td>
                        <a
                            class="info"
                            href="{{ route('allergenen.leverancier', $product->Id) }}"
                            title="Leverancierinformatie"
                            aria-label="Info over de leverancier van {{ $product->Naam }}"
                        >?</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Er zijn geen producten met dit allergeen.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($aantalPaginas > 1)
        <nav class="paginas" aria-label="Paginering">
            @if ($pagina > 1)
                <a href="{{ route('allergenen.index', array_filter(['page' => $pagina - 1, 'allergeen' => $gekozen])) }}">Vorige</a>
            @else
                <span>Vorige</span>
            @endif

            @for ($nummer = 1; $nummer <= $aantalPaginas; $nummer++)
                <a
                    href="{{ route('allergenen.index', array_filter(['page' => $nummer, 'allergeen' => $gekozen])) }}"
                    @class(['actief' => $nummer === $pagina])
                >{{ $nummer }}</a>
            @endfor

            @if ($pagina < $aantalPaginas)
                <a href="{{ route('allergenen.index', array_filter(['page' => $pagina + 1, 'allergeen' => $gekozen])) }}">Volgende</a>
            @else
                <span>Volgende</span>
            @endif
        </nav>
    @endif
</x-jamin-layout>
