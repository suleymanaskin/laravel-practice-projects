<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Blade Isset ve Empty Direktifleri</title>
</head>
<body style="font-family: sans-serif; padding: 40px; font-size: 18px;">

    <h3>1. Isset Direktifi (Değişken tanımlı ve null değilse gösterir)</h3>
    @isset($profilFoto)
        <img src="{{ $profilFoto }}" alt="Profil">
    @endisset

    <hr style="margin: 30px 0;">

    <h3>2. Empty Direktifi (Dizi/değer boşsa çalışır)</h3>
    @empty($duyurular)
        <p style="color: gray;">Aktif duyuru bulunmamaktadır.</p>
    @endempty

</body>
</html>