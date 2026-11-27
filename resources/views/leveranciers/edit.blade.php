<x-jamin-layout title="Wijzig Leveranciergegevens">
    <h1>Wijzig Leveranciergegevens</h1>
    <p class="intro">{{ $leverancier->Naam }}</p>

    <form class="kaart" method="POST" action="{{ route('leveranciers.update', $leverancier->Id) }}">
        @csrf

        @if ($errors->any())
            <div class="fouten">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <label for="naam">Naam</label>
        <input id="naam" name="naam" value="{{ old('naam', $leverancier->Naam) }}" maxlength="100" required>

        <label for="contactpersoon">Contactpersoon</label>
        <input id="contactpersoon" name="contactpersoon" value="{{ old('contactpersoon', $leverancier->ContactPersoon) }}" maxlength="100" required>

        <label for="leveranciernummer">Leveranciernummer</label>
        <input id="leveranciernummer" name="leveranciernummer" value="{{ old('leveranciernummer', $leverancier->LeverancierNummer) }}" maxlength="20" required>

        <label for="mobiel">Mobiel</label>
        <input id="mobiel" name="mobiel" value="{{ old('mobiel', $leverancier->Mobiel) }}" maxlength="20" required>

        <label for="straat">Straatnaam</label>
        <input id="straat" name="straat" value="{{ old('straat', $leverancier->Straat) }}" maxlength="100" required>

        <label for="huisnummer">Huisnummer</label>
        <input id="huisnummer" name="huisnummer" value="{{ old('huisnummer', $leverancier->Huisnummer) }}" maxlength="10" required>

        <label for="postcode">Postcode</label>
        <input id="postcode" name="postcode" value="{{ old('postcode', $leverancier->Postcode) }}" maxlength="6" required>

        <label for="stad">Stad</label>
        <input id="stad" name="stad" value="{{ old('stad', $leverancier->Stad) }}" maxlength="100" required>

        <div class="acties">
            <button type="submit">Sla op</button>
            <a class="knop secundair" href="{{ route('leveranciers.show', $leverancier->Id) }}">Annuleren</a>
        </div>
    </form>
</x-jamin-layout>
