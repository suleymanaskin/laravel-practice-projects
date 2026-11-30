<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Blade Forelse Direktifi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container" style="max-width: 500px;">

        <h4 class="mb-3">Dönem Dersleri</h4>

        {{-- @forelse: Dizi doluysa döngüyü çalıştırır, boşsa @empty bloğuna düşer --}}
        <ul class="list-group">
            @forelse($dersler as $ders)
                <li class="list-group-item">{{ $ders }}</li>
            @empty
                <li class="list-group-item text-danger">Bu döneme ait ders bulunamadı.</li>
            @endforelse
        </ul>

    </div>
</body>
</html>