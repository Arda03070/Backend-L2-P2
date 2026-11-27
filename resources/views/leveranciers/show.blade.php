<x-jamin-layout title="Leverancier Details">
    <h1>Leverancier Details</h1>
    <p class="intro">{{ $leverancier->Naam }}</p>

    <dl>
        <dt>Naam</dt>
        <dd>{{ $leverancier->Naam }}</dd>
        <dt>Contactpersoon</dt>
        <dd>{{ $leverancier->ContactPersoon }}</dd>
        <dt>Leveranciernummer</dt>
        <dd>{{ $leverancier->LeverancierNummer }}</dd>
        <dt>Mobiel</dt>
        <dd>{{ $leverancier->Mobiel }}</dd>
        <dt>Straatnaam</dt>
        <dd>{{ $leverancier->Straat }}</dd>
        <dt>Huisnummer</dt>
        <dd>{{ $leverancier->Huisnummer }}</dd>
        <dt>Postcode</dt>
        <dd>{{ $leverancier->Postcode }}</dd>
        <dt>Stad</dt>
        <dd>{{ $leverancier->Stad }}</dd>
    </dl>

    <div class="acties">
        <a class="knop" href="{{ route('leveranciers.edit', $leverancier->Id) }}">Wijzig</a>
        <a class="knop secundair" href="{{ route('leveranciers.index') }}">Terug naar overzicht</a>
    </div>
</x-jamin-layout>
