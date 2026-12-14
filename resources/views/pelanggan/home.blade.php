
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Camping</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Rental Camping</a>

        <div class="ms-auto">
            <a href="{{ route('login') }}" class="btn btn-outline-light me-2">
                Login
            </a>

            <a href="{{ route('register') }}" class="btn btn-light text-success">
                Daftar
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h1 class="fw-bold display-5">
                Petualangan Alam Dimulai dari Sini!
            </h1>

            <p class="text-muted fs-5 mt-3">
                Sewa perlengkapan camping dengan mudah,
                praktis, dan nyaman. Siapkan perlengkapanmu
                dan nikmati petualangan bersama alam.
            </p>

            <a href="{{ route('register') }}" class="btn btn-success btn-lg mt-3">
                Mulai Sekarang
            </a>
        </div>

        <div class="col-md-5 text-center mt-4 mt-md-0">
            <div class="bg-light rounded p-5">
                <h1 style="font-size: 90px;">🏕️</h1>
                <h4 class="fw-bold">Rental Camping</h4>
                <p class="text-muted mb-0">
                    Teman terbaik petualanganmu
                </p>
            </div>
        </div>
    </div>
</div>

<footer class="bg-success text-white text-center py-3 mt-5">
    <p class="mb-0">
        &copy; 2026 Rental Camping. All Rights Reserved.
    </p>
</footer>

</body>
</html>
