<?php include 'view/header.php'; ?>
<?php include 'view/navbar.php'; ?>

    <header class="hero-section text-center">
        <div class="container">
            <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 rounded-pill px-3 py-2 mb-3">🚀 #1 Database WFC Mahasiswa</span>
            <h1 class="display-4 fw-bold mb-3">Power Up Your <span style="color: var(--volt-accent);">Productivity</span></h1>
            <p class="lead mb-5 opacity-75">Cari spot nugas dengan WiFi kencang & colokan melimpah.</p>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="search-box">
                        <input type="text" id="searchInput" class="search-input" placeholder="Cari nama kafe atau area kampus...">
                        <button class="btn btn-warning rounded-pill px-4 fw-bold" onclick="searchCafe()">Cari</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h5 class="text-primary fw-bold text-uppercase small ls-1">Rekomendasi Editor</h5>
                <h2 class="fw-bold">Spot Pilihan Minggu Ini 🔥</h2>
            </div>
        </div>

        <div class="row g-4" id="guest-list">
            <div class="col-md-4 card-item">
                <div class="card card-volt">
                    <img src="assets/gambar/cafe_1.jpg" class="card-img-top">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">Kopi Senja Utama</h5>
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-star"></i> 4.8</span>
                        </div>
                        <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot"></i> 500m dari Kampus</p>
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge badge-wifi px-3 py-2 rounded-pill">WiFi 40 Mbps</span>
                            <span class="badge badge-plug px-3 py-2 rounded-pill">Colokan Banyak</span>
                        </div>
                        <p class="small text-secondary">"Hening banget, pas buat skripsian."</p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <button class="btn btn-outline-primary w-100 rounded-pill" onclick="cekAkses(this)">Lihat Detail</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 card-item">
                <div class="card card-volt">
                    <img src="assets/gambar/cafe_2.jpg" class="card-img-top">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">Library Cafe</h5>
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-star"></i> 4.5</span>
                        </div>
                        <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot"></i> Jl. Anggrek Raya</p>
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge badge-wifi px-3 py-2 rounded-pill">WiFi 20 Mbps</span>
                            <span class="badge badge-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Colokan Dikit</span>
                        </div>
                        <p class="small text-secondary">"Buka 24 jam tapi rebutan colokan."</p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                         <button class="btn btn-outline-primary w-100 rounded-pill" onclick="cekAkses(this)">Lihat Detail</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 card-item">
                <div class="card card-volt">
                    <img src="assets/gambar/cafe_3.jpg" class="card-img-top">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">Volt Space</h5>
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-star"></i> 4.9</span>
                        </div>
                        <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot"></i> Ruko Cempaka</p>
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge badge-wifi px-3 py-2 rounded-pill">WiFi 100 Mbps</span>
                            <span class="badge badge-plug px-3 py-2 rounded-pill">Colokan Tiap Meja</span>
                        </div>
                        <p class="small text-secondary">"Hidden Gem! Internet kenceng parah."</p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                         <button class="btn btn-outline-primary w-100 rounded-pill" onclick="cekAkses(this)">Lihat Detail</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 card-item extra-card d-none">
                <div class="card card-volt">
                    <img src="assets\gambar\cafe_4.jpg" class="card-img-top">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">Ngopi Doeloe</h5>
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-star"></i> 4.7</span>
                        </div>
                        <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot"></i> Simpang Dago</p>
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge badge-wifi px-3 py-2 rounded-pill">WiFi 25 Mbps</span>
                            <span class="badge badge-plug px-3 py-2 rounded-pill">Colokan Sedikit</span>
                        </div>
                        <p class="small text-secondary">"Suasana enak buat ngobrol sambil kerja ringan."</p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                         <button class="btn btn-outline-primary w-100 rounded-pill" onclick="cekAkses(this)">Lihat Detail</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 card-item extra-card d-none">
                <div class="card card-volt">
                    <img src="assets/gambar/cafe_5.jpg" class="card-img-top">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">Upnormal Coffee</h5>
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-star"></i> 4.6</span>
                        </div>
                        <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot"></i> Jl. Dipatiukur</p>
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge badge-wifi px-3 py-2 rounded-pill">WiFi 60 Mbps</span>
                            <span class="badge badge-plug px-3 py-2 rounded-pill">Colokan Banyak</span>
                        </div>
                        <p class="small text-secondary">"Rame sih, tapi colokan ada di mana-mana."</p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                         <button class="btn btn-outline-primary w-100 rounded-pill" onclick="cekAkses(this)">Lihat Detail</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="no-result" class="text-center d-none mt-5">
            <i class="fa-solid fa-search fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Waduh, tempatnya gak ketemu nih.</h4>
        </div>

        <div id="paywall-block" class="mt-5">
            <div class="row blur-wrapper mb-3">
                <div class="col-md-4"><div class="card h-100 bg-light border-0" style="height: 250px;"></div></div>
                <div class="col-md-4"><div class="card h-100 bg-light border-0" style="height: 250px;"></div></div>
                <div class="col-md-4"><div class="card h-100 bg-light border-0" style="height: 250px;"></div></div>
            </div>
            <div class="paywall-container shadow-sm" style="margin-top: -200px;">
                <div class="mb-3"><span class="bg-warning bg-opacity-25 text-warning p-3 rounded-circle fs-2"><i class="fa-solid fa-lock"></i></span></div>
                <h2 class="fw-bold mb-3">Ups, Mentok di sini... 🫣</h2>
                <p class="text-muted mb-4 lead" style="max-width: 600px; margin: 0 auto;">Masih ada <strong>50+ Spot Hidden Gem</strong> lainnya. Login untuk akses full database & fitur anonim.</p>
                <button class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow" onclick="openModal('login')">Buka Akses Lengkap <i class="fa-solid fa-arrow-right ms-2"></i></button>
            </div>
        </div>
    </div>

<?php include 'view/modals.php'; ?>
<?php include 'view/footer.php'; ?>