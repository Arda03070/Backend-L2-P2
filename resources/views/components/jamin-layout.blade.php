@props(['title' => 'Jamin Manager', 'redirectUrl' => null])
<!DOCTYPE html>
<html lang="nl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }}</title>
        @if ($redirectUrl)
            <meta http-equiv="refresh" content="3;url={{ $redirectUrl }}">
        @endif
        <style>
            body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
            header { background: #fff; border-bottom: 1px solid #ddd; }
            .balk { max-width: 980px; margin: 0 auto; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
            .merk { color: #1f4e79; font-weight: bold; text-decoration: none; font-size: 18px; }
            main { max-width: 980px; margin: 0 auto; padding: 28px 20px 48px; }
            h1 { font-size: 24px; margin: 0 0 8px; }
            p.intro { margin-top: 0; color: #444; }
            table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 16px; }
            th, td { border: 1px solid #ccc; padding: 10px; text-align: left; vertical-align: middle; }
            th { background: #1f4e79; color: #fff; }
            tbody tr:nth-child(even) { background: #f3f6f9; }
            a { color: #1f4e79; }
            button, .knop { display: inline-block; background: #1f4e79; color: #fff; border: 0; border-radius: 4px; padding: 8px 14px; text-decoration: none; cursor: pointer; font-size: 14px; }
            button.secundair, .knop.secundair { background: #fff; color: #1f4e79; border: 1px solid #1f4e79; }
            .pen { color: #1f4e79; display: flex; align-items: center; width: 100%; min-height: 28px; }
            .pen svg { pointer-events: none; }
            .kaart { background: #fff; border: 1px solid #ddd; padding: 20px; max-width: 420px; }
            label { display: block; margin: 12px 0 4px; font-weight: bold; }
            input, select { box-sizing: border-box; padding: 8px; border: 1px solid #bbb; border-radius: 4px; font-size: 14px; }
            input { width: 100%; }
            select { min-width: 220px; background: #fff; }
            .filter { display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; margin-top: 8px; }
            .filter label { margin: 0 0 4px; }
            .info { display: inline-flex; width: 28px; height: 28px; align-items: center; justify-content: center; border: 2px solid #1f4e79; border-radius: 50%; color: #1f4e79; font-weight: bold; text-decoration: none; }
            .fouten { background: #fde8e8; border: 1px solid #f5b5b5; padding: 12px; margin-bottom: 16px; }
            .melding { padding: 14px; margin: 16px 0; border: 1px solid; }
            .melding.gelukt { background: #e8f6ee; border-color: #9ddeb4; }
            .melding.fout { background: #fde8e8; border-color: #f5b5b5; }
            .paginas { display: flex; gap: 8px; align-items: center; margin-top: 16px; }
            .paginas a, .paginas span { min-width: 32px; text-align: center; padding: 6px 10px; border: 1px solid #ccc; background: #fff; text-decoration: none; }
            .paginas a.actief { background: #1f4e79; color: #fff; border-color: #1f4e79; }
            dl { display: grid; grid-template-columns: 180px 1fr; gap: 8px 16px; background: #fff; border: 1px solid #ddd; padding: 16px; }
            dt { font-weight: bold; }
            dd { margin: 0; }
            .acties { display: flex; gap: 8px; margin-top: 16px; }
            form.uitloggen { margin: 0; }
        </style>
    </head>
    <body>
        <header>
            <div class="balk">
                <a class="merk" href="{{ route('home') }}">Jamin Manager</a>
                @auth
                    <form class="uitloggen" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="secundair" type="submit">Uitloggen</button>
                    </form>
                @endauth
            </div>
        </header>
        <main>
            {{ $slot }}
        </main>
        @if ($redirectUrl)
            <script>
                setTimeout(function () {
                    window.location.href = @json($redirectUrl);
                }, 3000);
            </script>
        @endif
    </body>
</html>
