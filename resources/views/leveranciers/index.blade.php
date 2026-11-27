<x-jamin-layout title="Overzicht leveranciers">
    <h1>Overzicht leveranciers</h1>
    <p class="intro">
        Leveranciers {{ $van }} t/m {{ $tot }} van {{ $totaal }}.
        Maximaal 4 leveranciers per pagina.
    </p>

    <table>
        <thead>
            <tr>
                <th>Naam</th>
                <th>Contactpersoon</th>
                <th>Leveranciernummer</th>
                <th>Mobiel</th>
                <th>Leverancier Details</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($leveranciers as $leverancier)
                <tr>
                    <td>{{ $leverancier->Naam }}</td>
                    <td>{{ $leverancier->ContactPersoon }}</td>
                    <td>{{ $leverancier->LeverancierNummer }}</td>
                    <td>{{ $leverancier->Mobiel }}</td>
                    <td>
                        <a
                            class="pen"
                            href="{{ route('leveranciers.show', $leverancier->Id) }}"
                            title="Leverancier Details"
                            aria-label="Leverancier Details van {{ $leverancier->Naam }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                            </svg>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <nav class="paginas" aria-label="Paginering">
        @if ($pagina > 1)
            <a href="{{ route('leveranciers.index', ['page' => $pagina - 1]) }}">Vorige</a>
        @else
            <span>Vorige</span>
        @endif

        @for ($nummer = 1; $nummer <= $aantalPaginas; $nummer++)
            <a
                href="{{ route('leveranciers.index', ['page' => $nummer]) }}"
                @class(['actief' => $nummer === $pagina])
            >{{ $nummer }}</a>
        @endfor

        @if ($pagina < $aantalPaginas)
            <a href="{{ route('leveranciers.index', ['page' => $pagina + 1]) }}">Volgende</a>
        @else
            <span>Volgende</span>
        @endif
    </nav>
</x-jamin-layout>
