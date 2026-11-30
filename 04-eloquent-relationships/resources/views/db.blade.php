<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
            </div>
            <div class="col-12 border border-danger">
                <div class="row">
                    @forelse ($products as $product)
                        <div class="col-12">
                            {{$product->ProductName  }}
                        </div>    
                    @empty
                        <div class="col-12">
                            Herhangi bir kayıt bulunamadı
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</body>
</html>