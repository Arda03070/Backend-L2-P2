<x-jamin-layout title="Inloggen">
    <h1>Inloggen</h1>
    <p class="intro">Log in met je manageraccount van Jamin.</p>

    <form class="kaart" method="POST" action="{{ route('login') }}">
        @csrf

        @if ($errors->any())
            <div class="fouten">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <label for="email">E-mailadres</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Wachtwoord</label>
        <input id="password" name="password" type="password" required>

        <div class="acties">
            <button type="submit">Inloggen</button>
        </div>
    </form>
</x-jamin-layout>
