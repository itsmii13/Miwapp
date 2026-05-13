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
                            *Tampilan demo menggunakan aset lokal di <code>/public/images</code>.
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

        <!-- ========= Interactive Gallery ========= -->
        <section class="mi-gallery" data-mi-gallery>
            <div class="mi-gallery-head">
                <div>
                    <h2 class="mi-gallery-title">Interactive Gallery</h2>
                    <p class="mi-gallery-sub">
                        Klik tombol kategori atau thumbnail untuk mengganti tampilan preview. Semua asset gambar di folder <code>/public/images</code> ditampilkan.
                    </p>
                </div>

                <div class="mi-tabs" role="tablist" aria-label="Kategori tampilan">
                    <button class="mi-tab active" type="button" data-mi-tab="all" data-mi-active>
                        Semua
                    </button>
                    <button class="mi-tab" type="button" data-mi-tab="watch" data-mi-active>
                        Watch
                    </button>
                    <button class="mi-tab" type="button" data-mi-tab="cards" data-mi-active>
                        Cards
                    </button>
                </div>
            </div>

            <div class="mi-gallery-layout">
                <div class="mi-preview">
                    <div class="mi-preview-top">
                        <img data-mi-preview-img class="mi-preview-img" src="{{ asset('images/watch-main.png') }}" alt="MI Watch Preview">
                    </div>
                    <div class="mi-preview-bottom">
                        <h3 data-mi-preview-title>MI Watch — Stylish & Powerful</h3>
                        <p data-mi-preview-desc>Preview akan berubah sesuai pilihanmu.</p>
                    </div>
                </div>

                <div class="mi-thumbs">
                    <div class="mi-thumbs-grid" aria-label="Thumbnail gambar">
                        {{-- Watch --}}
                        <div class="mi-thumb" data-mi-thumb data-category="watch" role="button" tabindex="0" aria-label="Watch Main">
                            <img data-full="{{ asset('images/watch-main.png') }}" data-title="MI Watch (Main)" data-desc="Tampilan utama perangkat dengan nuansa modern." src="{{ asset('images/watch-main.png') }}" alt="MI Watch (Main)">
                            <div class="mi-thumb-label">Main</div>

                        </div>

                        <div class="mi-thumb" data-mi-thumb data-category="watch" role="button" tabindex="0" aria-label="Watch Front Blue">
                            <img data-full="{{ asset('images/watch-frontblue.png') }}" data-title="Watch Front (Blue)" data-desc="Bagian depan dengan warna biru elegan." src="{{ asset('images/watch-frontblue.png') }}" alt="Watch Front (Blue)">
                            <div class="mi-thumb-label">Front Blue</div>
                        </div>

                        <div class="mi-thumb" data-mi-thumb data-category="watch" role="button" tabindex="0" aria-label="Watch Front Black">
                            <img data-full="{{ asset('images/watch-frontblack.png') }}" data-title="Watch Front (Black)" data-desc="Bagian depan dengan karakter lebih tegas." src="{{ asset('images/watch-frontblack.png') }}" alt="Watch Front (Black)">
                            <div class="mi-thumb-label">Front Black</div>
                        </div>

                        <div class="mi-thumb" data-mi-thumb data-category="watch" role="button" tabindex="0" aria-label="Watch Back Blue">
                            <img data-full="{{ asset('images/watch-backblue.png') }}" data-title="Watch Back (Blue)" data-desc="Detail belakang dengan aksen biru." src="{{ asset('images/watch-backblue.png') }}" alt="Watch Back (Blue)">
                            <div class="mi-thumb-label">Back Blue</div>
                        </div>

                        <div class="mi-thumb" data-mi-thumb data-category="watch" role="button" tabindex="0" aria-label="Watch Back Black">
                            <img data-full="{{ asset('images/watch-backblack.png') }}" data-title="Watch Back (Black)" data-desc="Detail belakang berwarna hitam dengan kontras tajam." src="{{ asset('images/watch-backblack.png') }}" alt="Watch Back (Black)">
                            <div class="mi-thumb-label">Back Black</div>
                        </div>

                        {{-- Cards --}}
                        <div class="mi-thumb" data-mi-thumb data-category="cards" role="button" tabindex="0" aria-label="Watch Card Blue">
                            <img data-full="{{ asset('images/watch-card-blue.png') }}" data-title="Cards — Blue" data-desc="Widget bergaya untuk tampilan card berwarna biru." src="{{ asset('images/watch-card-blue.png') }}" alt="Watch Card Blue">
                            <div class="mi-thumb-label">Card Blue</div>
                        </div>

                        <div class="mi-thumb" data-mi-thumb data-category="cards" role="button" tabindex="0" aria-label="Watch Card Black">
                            <img data-full="{{ asset('images/watch-card-black.png') }}" data-title="Cards — Black" data-desc="Widget dengan kontras kuat, cocok untuk mode gelap." src="{{ asset('images/watch-card-black.png') }}" alt="Watch Card Black">
                            <div class="mi-thumb-label">Card Black</div>
                        </div>

                        <div class="mi-thumb" data-mi-thumb data-category="cards" role="button" tabindex="0" aria-label="Watch Card Pink">
                            <img data-full="{{ asset('images/watch-card-pink.png') }}" data-title="Cards — Pink" data-desc="Widget playful dengan nuansa pink yang energik." src="{{ asset('images/watch-card-pink.png') }}" alt="Watch Card Pink">
                            <div class="mi-thumb-label">Card Pink</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

</body>
</html>


