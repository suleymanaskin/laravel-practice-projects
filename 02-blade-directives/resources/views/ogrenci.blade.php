<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Blade Unless Direktifi</title>
</head>
<body style="font-family: sans-serif; padding: 40px; font-size: 18px;">

    <h3>Öğrenci: {{ $ogrenci->ad }}</h3>

    
    @unless($ogrenci->aktif_mi)
        <div style="background-color: #fff3cd; color: #856404; padding: 12px; border: 1px solid #ffeeba; border-radius: 4px; max-width: 500px;">
            Öğrenci kaydı henüz danışman tarafından onaylanmamıştır.
        </div>
    @endunless

</body>
</html>