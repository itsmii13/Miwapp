<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MI WATCH</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <main class="container px-4">
        <section class="mi-hero">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="glass p-4 p-md-5">
                        <h1 class="mi-title mb-2">MI Watch — Stylish & Powerful</h1>
                        <p class="mi-subtitle mb-4">
                            Jam tangan modern dengan desain premium. Siap untuk menemani aktivitas harianmu.
                        </p>

                        <div class="mi-badges mb-4">
                            <span class="mi-badge">GPS Akurat</span>
                            <span class="mi-badge">Pantau Kesehatan</span>
                            <span class="mi-badge">Battery Long Life</span>
                        </div>

                        <div class="d-flex flex-wrap gap-3">
                            <button class="btn-watch" type="button">ADD CART</button>
                            <a class="btn btn-outline-light rounded-3 px-4 py-3 fw-bold" href="#features">
                                Explore Features
                            </a>
                        </div>

                        <div class="mi-divider"></div>

                        <p class="mb-0" style="color:rgba(234,242,255,.72); font-size:14px;">
                            
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="watch-wrap">
                        <img src="{{ asset('images/watch-main.png') }}" class="watch-main" alt="MI Watch">
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="feature-section">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <h4>GPS Akurat</h4>
                        <p>Lock track cepat dan presisi tinggi.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-box">
                        <h4>Pantau Kesehatan</h4>
                        <p>Heart rate dan sleep monitoring.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-box">
                        <h4>Battery Long Life</h4>
                        <p>Tahan sampai 11 hari.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-5 pb-5">
            <div class="row mt-1 g-4">
                <div class="col-md-4">
                    <div class="style-card">
                        <img src="{{ asset('images/watch-card-blue.png') }}" alt="Watch Blue">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="style-card">
                        <img src="{{ asset('images/watch-card-black.png') }}" alt="Watch Black">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="style-card">
                        <img src="{{ asset('images/watch-card-pink.png') }}" alt="Watch Pink">
                    </div>
                </div>
            </div>
        </section>
    </main>

</body>
</html>


