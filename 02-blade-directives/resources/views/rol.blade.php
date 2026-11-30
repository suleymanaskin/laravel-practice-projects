<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Blade Switch Direktifi</title>
</head>
<body style="font-family: sans-serif; padding: 40px; font-size: 18px;">

    <p>Aktif Kullanıcı Rolü: <strong>{{ $rol }}</strong></p>

    {{-- @switch - @case - @default Yapısı --}}
    @switch($rol)
        @case('admin')
            <p style="color: darkred; font-weight: bold;">Bölüm Başkanı Paneli</p>
            @break

        @case('hoca')
            <p style="color: darkblue; font-weight: bold;">Öğretim Görevlisi Not Giriş Ekranı</p>
            @break

        @default
            <p style="color: green; font-weight: bold;">Öğrenci Ders Portalı</p>
    @endswitch

</body>
</html>