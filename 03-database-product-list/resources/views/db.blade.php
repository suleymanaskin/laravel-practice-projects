<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Listesi</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Üst Menü -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Laravel 3. Hafta - Veritabanı Uygulaması</span>
        </div>
    </nav>

    <!-- Ana Gövde -->
    <main class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Ürün Listesi</h2>
            <span class="badge bg-primary fs-6">Toplam: {{ count($products) }} Ürün</span>
        </div>

        <div class="row">
            {{-- @forelse ve @empty kullanımı --}}
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title text-primary">{{ $product->name }}</h5>
                                
                                {{-- @unless: is_active true DEĞİLSE çalışır --}}
                                @unless($product->is_active)
                                    <span class="badge bg-danger">Tükendi</span>
                                @endunless
                            </div>

                            {{-- @isset: Açıklama null değilse gösterir --}}
                            @isset($product->description)
                                <p class="card-text text-muted mt-2">{{ $product->description }}</p>
                            @else
                                <p class="card-text text-muted fst-italic mt-2">Bu ürün için açıklama girilmemiş.</p>
                            @endisset
                        </div>

                        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                            <strong class="text-success fs-5">{{ number_format($product->price, 2) }} ₺</strong>
                            
                            {{-- @empty testi: Açıklama boşsa bilgi rozeti gösterir --}}
                            @empty($product->description)
                                <span class="badge bg-secondary">Açıklamasız</span>
                            @endempty
                        </div>
                    </div>
                </div>
            @empty
                {{-- Veritabanında hiç ürün yoksa bu blok çalışır --}}
                <div class="col-12">
                    <div class="alert alert-warning text-center py-4">
                        <h4>Henüz kayıtlı bir ürün bulunamadı!</h4>
                        <p class="mb-0">phpMyAdmin üzerinden `products` tablosuna veri ekleyip sayfayı yenileyiniz.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Alt Kısım -->
    <footer class="bg-white text-center py-3 border-top mt-5">
        <div class="container text-muted small">
            Laravel Öğreniyorum &copy; {{ date('Y') }}
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>