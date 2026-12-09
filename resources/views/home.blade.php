<x-jamin-layout title="Jamin Manager">
    <h1>Jamin Manager</h1>
    <p class="intro">Kies een onderdeel om allergenen of leveranciers te bekijken.</p>
    <p>
        <a class="knop" href="{{ route('allergenen.index') }}">Overzicht Allergenen</a>
    </p>
    <p>
        <a class="knop" href="{{ route('leveranciers.index') }}">Wijzigen Leveranciers</a>
    </p>
</x-jamin-layout>
