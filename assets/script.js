// --- 1. FITUR PENCARIAN (SEARCH) ---
function searchCafe() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.querySelectorAll('#guest-list .card-item');
    let foundCount = 0;
    
    // Reset pesan "tidak ditemukan"
    document.getElementById('no-result').classList.add('d-none');

    cards.forEach(card => {
        let title = card.querySelector('h5').innerText.toLowerCase();
        
        if (title.includes(input)) {
            card.classList.remove('d-none'); // Munculkan
            foundCount++;
        } else {
            card.classList.add('d-none'); // Sembunyikan
        }
    });

    // Tampilkan pesan jika kosong
    let noResultMsg = document.getElementById('no-result');
    if (foundCount === 0) noResultMsg.classList.remove('d-none');
    else noResultMsg.classList.add('d-none');
}

// --- 2. FITUR CEK AKSES (SATPAM LOGIN) ---
// Variabel isLoggedIn dikirim dari PHP di footer.php
// --- 2. FITUR CEK AKSES (SATPAM LOGIN) ---
// --- 2. FITUR CEK AKSES (SATPAM LOGIN & FILTER REVIEW) ---
function cekAkses(btnElement) {
    
    // 1. Ambil ID Tempat dari tombol yang diklik
    var idTempat = btnElement.getAttribute('data-id'); 

    if (isLoggedIn === false) {
        // --- KALO BELUM LOGIN ---
        alert("🔒 Eits, konten ini khusus member! Login dulu yuk."); 
        const modalAuth = new bootstrap.Modal(document.getElementById('authModal'));
        modalAuth.show();

    } else {
        // --- KALO SUDAH LOGIN ---
        
        // A. Masukkan ID Cafe ke Input Rahasia (Untuk Form Submit)
        var inputRahasia = document.getElementById('inputPlaceId');
        if (inputRahasia) {
            inputRahasia.value = idTempat;
        }

        // B. Ambil Data Lain dari Kartu (Gambar, Judul, Lokasi)
        const card = btnElement.closest('.card-volt');
        const title = card.querySelector('h5').innerText;
        const imgSrc = card.querySelector('img').src;
        const loc = card.querySelector('.text-muted').innerText;
        
        // C. Isi data ke Tampilan Modal Detail
        document.getElementById('detailTitle').innerText = title;
        document.getElementById('detailImg').src = imgSrc;
        document.getElementById('detailLoc').innerText = loc;

        // ==========================================
        // D. LOGIKA FILTER REVIEW (SUPAYA GAK CAMPUR)
        // ==========================================
        
        // Ambil semua elemen review yang ada di modal
        // (Pastikan di modal_app.php kamu sudah menambahkan class 'review-item')
        let allReviews = document.querySelectorAll('.review-item');
        let adaReview = false;

        allReviews.forEach(item => {
            // Ambil ID tempat milik si review itu
            let reviewPlaceId = item.getAttribute('data-place-id');

            // Cek: Apakah ID review ini SAMA dengan ID Cafe yang lagi dibuka?
            if (reviewPlaceId == idTempat) {
                item.classList.remove('d-none'); // Munculkan (Cocok)
                adaReview = true;
            } else {
                item.classList.add('d-none'); // Sembunyikan (Punya tetangga)
            }
        });

        // Tampilkan pesan "Belum ada review" jika kosong setelah difilter
        // (Asumsi kamu punya div id="msgReviewKosong" di modal_app.php, kalau gak ada skip aja)
        let msgKosong = document.getElementById('msgReviewKosong');
        if (msgKosong) {
            if (!adaReview) msgKosong.style.display = 'block';
            else msgKosong.style.display = 'none';
        }

        // ==========================================
        
        // E. Buka Modal Akhirnya
        const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
        detailModal.show();
    }
}

// --- 3. FITUR TOGGLE FORM REVIEW ---
function toggleReviewForm() {
    const formContainer = document.getElementById('formReviewContainer');
    formContainer.classList.toggle('d-none');
}

// --- 4. FITUR LOGIKA SLIDING ANIMASI (LOGIN <-> REGISTER) ---
// Ini cuma buat animasi geser kotak, tidak menahan submit form
const wrapper = document.querySelector('.wrapper');
const registerLink = document.querySelector('.register-link');
const loginLink = document.querySelector('.login-link');

if(registerLink && loginLink) {
    registerLink.onclick = (e) => {
        e.preventDefault(); // Ini cuma cegah link biasa, bukan form submit
        wrapper.classList.add('active'); // Geser ke Register
    }
    loginLink.onclick = (e) => {
        e.preventDefault();
        wrapper.classList.remove('active'); // Geser ke Login
    }
}

// --- 5. FUNGSI MEMBUKA MODAL MANUAL ---
function openModal(type) {
    const modalAuth = new bootstrap.Modal(document.getElementById('authModal'));
    modalAuth.show();
    
    if (type === 'register') {
        wrapper.classList.add('active');
    } else {
        wrapper.classList.remove('active');
    }
}

function openAddSpotModal() {
    new bootstrap.Modal(document.getElementById('addSpotModal')).show();
}

// --- 6. FIX: PAKSA TUTUP DROPDOWN (METODE BRUTE FORCE) ---
// Script ini akan berjalan otomatis saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    
    // Ambil semua item di dalam dropdown
    var dropdownItems = document.querySelectorAll('.dropdown-item');

    dropdownItems.forEach(function(item) {
        item.addEventListener('click', function() {
            // 1. Cari elemen menu & tombol yang sedang ada class 'show' (artinya lagi kebuka)
            var openMenus = document.querySelectorAll('.dropdown-menu.show');
            var openToggles = document.querySelectorAll('.dropdown-toggle.show');

            // 2. Hapus class 'show' SECARA PAKSA
            // Ini bikin menunya langsung hilang tanpa animasi Bootstrap
            openMenus.forEach(function(el) {
                el.classList.remove('show');
            });
            
            openToggles.forEach(function(el) {
                el.classList.remove('show');
                el.setAttribute('aria-expanded', 'false'); // Reset status aksesibilitas
            });
        });
    });
});

function showDetail(btn) {
    // 1. AMBIL Data dari tombol yang diklik (termasuk WiFi & Colokan)
    const id = btn.dataset.id;
    const name = btn.dataset.name;
    const address = btn.dataset.address;
    const image = btn.dataset.image;
    
    // Ini bagian penting yang kemarin belum sinkron:
    const wifi = btn.dataset.wifi;   
    const power = btn.dataset.power; 

    // 2. TEMPEL ke Modal (Sesuai ID yang sudah kita pasang tadi)
    document.getElementById('detailTitle').innerText = name;
    document.getElementById('detailLoc').innerText = address;
    document.getElementById('detailImg').src = 'assets/gambar/' + image;

    // Tempel data WiFi & Colokan
    document.getElementById('detailWifi').innerText = wifi;  
    document.getElementById('detailPower').innerText = power;

    // 3. Update ID untuk keperluan form Review & Hapus
    document.getElementById('inputPlaceId').value = id;
    
    // (Opsional) Kalau ada input hidden buat hapus di dalam modal
    // const deleteInput = document.querySelector('input[name="place_id"]');
    // if(deleteInput) deleteInput.value = id;

    // 4. TAMPILKAN Modal
    const myModal = new bootstrap.Modal(document.getElementById('detailModal'));
    myModal.show();
}