<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Blade Loop Demosu</title>
    <style>
        body { font-family: sans-serif; padding: 30px; font-size: 16px; }
        .tek { background-color: #f2f2f2; }
        .cift { background-color: #ffffff; }
        .satir { padding: 10px; border-bottom: 1px solid #ccc; }
    </style>
</head>
<body>

    <h3>Öğrenci Listesi ($loop Özellikleri)</h3>

    
    @foreach($ogrenciler as $ogrenci)
        <div class="satir {{ $loop->odd ? 'tek' : 'cift' }}">
            Sıra {{ $loop->iteration }} / {{ $loop->count }}: {{ $ogrenci }}

            @if($loop->first)
                <strong style="color: green;">— Dönem Birincisi</strong>
            @endif
        </div>
    @endforeach

</body>
</html>