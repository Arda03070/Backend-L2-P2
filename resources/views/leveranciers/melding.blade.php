<x-jamin-layout
    title="Leveranciergegevens"
    :redirect-url="route('leveranciers.show', $leverancierId)"
>
    <h1>{{ $gelukt ? 'Opgeslagen' : 'Wijzigen mislukt' }}</h1>
    <p class="melding {{ $gelukt ? 'gelukt' : 'fout' }}" role="status">{{ $melding }}</p>
    <p>Je wordt over 3 seconden doorgestuurd naar Leverancier Details.</p>
</x-jamin-layout>
