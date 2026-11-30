<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Blade If Direktifi</title>
</head>
<body style="font-family: sans-serif; padding: 40px; font-size: 20px;">

    <p>Öğrenci Notu: <strong>{{ $not }}</strong></p>

   
    @if($not >= 90)
        <span style="color: green; font-weight: bold;">Harf Notu: A</span>
    @elseif($not >= 70)
        <span style="color: blue; font-weight: bold;">Harf Notu: B</span>
    @else
        <span style="color: red; font-weight: bold;">Kaldı</span>
    @endif

</body>
</html>