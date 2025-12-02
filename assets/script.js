// --- STATUS LOGIN ---
// Default: false (Belum Login)
let isLoggedIn = false;

// --- FITUR PENCARIAN (SEARCH) ---
function searchCafe() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.querySelectorAll('#guest-list .card-item');
    let foundCount = 0;
    
    // Reset pesan "tidak ditemukan" dulu
    document.getElementById('no-result').classList.add('d-none');

    cards.forEach(card => {
        let title = card.querySelector('.card-body h5').innerText.toLowerCase();
        
        // PENTING: Jika belum login, jangan cari di kartu ekstra (yang hidden)
        if (!isLoggedIn && card.classList.contains('extra-card')) return;
        
        if (title.includes(input)) {
            card.classList.remove('d-none'); // Munculkan kalau cocok
            foundCount++;
        } else {
            card.classList.add('d-none'); // Sembunyikan kalau tidak cocok
        }
    });

    // Tampilkan pesan error jika tidak ada hasil
    let noResultMsg = document.getElementById('no-result');
    if (foundCount === 0) noResultMsg.classList.remove('d-none');
    else noResultMsg.classList.add('d-none');
}

// --- CEK AKSES DETAIL (GATED CONTENT) ---
function cekAkses(btnElement) {
    if (!isLoggedIn) {
        // Kalau belum login, paksa buka modal Login
        openModal('login');
    } else {
        // Kalau sudah login, buka Modal Detail
        const card = btnElement.closest('.card-volt');
        const title = card.querySelector('h5').innerText;
        const imgSrc = card.querySelector('img').src;
        const loc = card.querySelector('.text-muted').innerText;
        
        // Isi data dummy ke modal detail
        document.getElementById('detailTitle').innerText = title;
        document.getElementById('detailImg').src = imgSrc;
        document.getElementById('detailLoc').innerText = loc;
        
        // Reset form review biar tertutup dulu
        document.getElementById('formReviewContainer').classList.add('d-none'); 
        
        // Tampilkan Modal
        new bootstrap.Modal(document.getElementById('detailModal')).show();
    }
}

// --- FITUR REVIEW ---
function toggleReviewForm() {
    document.getElementById('formReviewContainer').classList.toggle('d-none');
}

document.getElementById('formSubmitReview').addEventListener('submit', function(e) {
    e.preventDefault(); // Mencegah reload halaman
    
    // Ambil data dari form
    const comment = this.querySelector('textarea').value;
    const wifi = this.querySelector('select').value; 
    const isAnonim = document.getElementById('anonimCheck').checked;
    
    let userName = "Budi Santoso";
    let userAvatar = "https://ui-avatars.com/api/?name=Budi+Santoso&background=0D8ABC&color=fff";
    
    if (isAnonim) {
        userName = "Mahasiswa Misterius 🕵️";
        userAvatar = "https://ui-avatars.com/api/?name=X&background=333&color=fff";
    }

    // Template HTML untuk Review Baru
    const newReviewHTML = `
        <div class="d-flex mb-3 border-bottom pb-2 bg-primary bg-opacity-10 p-2 rounded">
            <img src="${userAvatar}" class="rounded-circle me-3" width="40" height="40">
            <div>
                <h6 class="mb-0 fw-bold">${userName} <span class="badge bg-primary ms-2" style="font-size: 0.6rem">BARU</span></h6>
                <p class="small text-muted mb-1">Baru saja</p>
                <p class="small mb-0">"${comment}"</p>
                <span class="badge bg-white text-dark border mt-1">WiFi: ${wifi}/5</span>
            </div>
        </div>
    `;
    
    // Masukkan review ke list paling atas
    const reviewList = document.getElementById('reviewList');
    reviewList.insertAdjacentHTML('afterbegin', newReviewHTML);
    
    alert("Review terkirim! Terima kasih kontribusinya ⚡");
    this.reset(); // Kosongkan form
    toggleReviewForm(); // Tutup form
});

// --- FITUR TAMBAH SPOT (UPLOAD FOTO) ---
function openAddSpotModal() {
    new bootstrap.Modal(document.getElementById('addSpotModal')).show();
}

document.getElementById('formAddSpot').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const fileInput = document.getElementById('newSpotImg');
    const file = fileInput.files[0];
    
    // Gunakan FileReader untuk membaca file gambar dari laptop user
    const reader = new FileReader();
    
    reader.onload = function(e) {
        const imgSrc = e.target.result; // Ini hasil gambar dalam format Base64
        
        const name = document.getElementById('newSpotName').value;
        const loc = document.getElementById('newSpotLoc').value;
        const wifi = document.getElementById('newSpotWifi').value;
        const plug = document.getElementById('newSpotPlug').value;
        const desc = document.getElementById('newSpotDesc').value;
        
        const isAnonim = document.getElementById('addSpotAnonim').checked;
        let uploaderName = "Budi Santoso";
        let uploaderAvatar = "https://ui-avatars.com/api/?name=Budi+Santoso&background=random";

        if (isAnonim) {
            uploaderName = "Mahasiswa Misterius 🕵️";
            uploaderAvatar = "https://ui-avatars.com/api/?name=X&background=333&color=fff";
        }

        // Template HTML untuk Kartu Baru
        const newCardHTML = `
        <div class="col-md-4 card-item fade-in-up">
            <div class="card card-volt">
                <img src="${imgSrc}" class="card-img-top">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold mb-0">${name}</h5>
                        <span class="badge bg-primary text-white"><i class="fa-solid fa-star"></i> Baru</span>
                    </div>
                    <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot"></i> ${loc}</p>
                    <div class="d-flex gap-2 mb-3">
                        <span class="badge badge-wifi px-3 py-2 rounded-pill"><i class="fa-solid fa-wifi"></i> ${wifi}</span>
                        <span class="badge badge-plug px-3 py-2 rounded-pill"><i class="fa-solid fa-bolt"></i> ${plug}</span>
                    </div>
                    
                    <div class="bg-light p-3 rounded mb-2">
                        <p class="small text-secondary mb-0 fst-italic">"${desc}"</p>
                    </div>

                    <div class="d-flex align-items-center mt-2">
                        <img src="${uploaderAvatar}" class="rounded-circle me-2" width="25">
                        <small class="text-muted" style="font-size: 0.8rem;">Ditambahkan oleh <strong>${uploaderName}</strong></small>
                    </div>

                </div>
                <div class="card-footer bg-white border-0 p-4 pt-0">
                    <button class="btn btn-outline-primary w-100 rounded-pill" onclick="cekAkses(this)">Lihat Detail</button>
                </div>
            </div>
        </div>
        `;

        // Masukkan kartu ke halaman depan
        const list = document.getElementById('guest-list');
        list.insertAdjacentHTML('afterbegin', newCardHTML);

        // Tutup modal
        bootstrap.Modal.getInstance(document.getElementById('addSpotModal')).hide();
        document.getElementById('formAddSpot').reset();
        alert("Spot berhasil ditambahkan! Foto kamu keren banget 📸");
    };

    if (file) {
        reader.readAsDataURL(file); // Mulai baca file
    } else {
        alert("Pilih foto dulu dong!");
    }
});

// --- LOGIKA ANIMASI LOGIN (SLIDING FORM) ---
const wrapper = document.querySelector('.wrapper');
const registerLink = document.querySelector('.register-link');
const loginLink = document.querySelector('.login-link');

// Event listener untuk tombol "Sign Up" kecil di bawah form login
if(registerLink && loginLink) {
    registerLink.onclick = (e) => {
        e.preventDefault();
        wrapper.classList.add('active'); // Geser ke kanan (Register Mode)
    }
    loginLink.onclick = (e) => {
        e.preventDefault();
        wrapper.classList.remove('active'); // Geser ke kiri (Login Mode)
    }
}

// Fungsi membuka modal dan mengatur mode awal
function openModal(mode) {
    const myModal = new bootstrap.Modal(document.getElementById('authModal'));
    myModal.show();
    
    // Reset posisi slide sesuai tombol yang diklik
    if (mode === 'login') {
        wrapper.classList.remove('active'); 
    } else {
        wrapper.classList.add('active');
    }
}

// Handle Submit Login (Simulasi)
document.getElementById('formLoginBaru').addEventListener('submit', function(e) {
    e.preventDefault();
    handleLoginSuccess();
});

// Handle Submit Register (Simulasi)
document.getElementById('formRegisterBaru').addEventListener('submit', function(e) {
    e.preventDefault();
    handleLoginSuccess();
});

// Fungsi Sukses Login (Mengubah Tampilan Web)
function handleLoginSuccess() {
    isLoggedIn = true;
    
    // Tutup modal auth
    bootstrap.Modal.getInstance(document.getElementById('authModal')).hide();
    
    // Buka modal welcome
    new bootstrap.Modal(document.getElementById('welcomeModal')).show();
    
    // Sembunyikan paywall
    document.getElementById('paywall-block').classList.add('d-none');
    
    // Tampilkan kartu-kartu yang tersembunyi
    const extraCards = document.querySelectorAll('.extra-card');
    extraCards.forEach(card => card.classList.remove('d-none'));
    
    // Munculkan menu "Tambah Spot" di navbar
    document.getElementById('nav-add-spot').classList.remove('d-none');
    
    // Ubah tombol Login jadi "Halo, Budi"
    document.getElementById('nav-auth-item').innerHTML = `
        <a href="#" class="link" style="color: var(--volt-accent);">
            <i class="fa-solid fa-user-circle me-1"></i> Halo, Budi
        </a>
    `;
}