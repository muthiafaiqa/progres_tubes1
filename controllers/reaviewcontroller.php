<?php
// Pastikan path modelnya benar
include_once 'models/review.php';

class reaviewcontroller { 

    private $conn;

    // 1. CONSTRUCTOR: Menangkap koneksi database dari index.php
    public function __construct($db) {
        $this->conn = $db;
    }

    // 2. INDEX: Menampilkan halaman daftar review
    public function index() {
        // Panggil model untuk ambil semua data
        // Asumsi di model ada function static getAll()
        // Jika di model Anda beda, sesuaikan baris ini
        $reviews = Review::getAll($this->conn); 
        
        // Panggil View
        include 'views/reviews/index.php';
    }

    // 3. CREATE: Menampilkan Form Tambah Review
    public function create() {
        include 'views/reviews/create.php';
    }

    // 4. STORE: Memproses penyimpanan review baru
    public function store() {
        // 1. Cek apakah user sudah login?
        if (!isset($_SESSION['user_id'])) {
            echo "<script>alert('Login dulu bos!'); window.location.href='index.php';</script>";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 2. Ambil data dari FORM (Sesuai name="..." di modal_app.php)
            $place_id       = $_POST['place_id'];      // ID Tempat (Input Hidden)
            $rating_wifi    = $_POST['rating_wifi'];   // Rating Wifi
            $rating_colokan = $_POST['rating_colokan'];// Rating Colokan
            $comment        = $_POST['komentar'];      // Komentar (Perhatikan namanya 'komentar')
            
            // 3. Ambil ID User dari SESSION (Bukan dari Form)
            $user_id        = $_SESSION['user_id']; 

            // 4. Panggil Model untuk simpan
            // Pastikan urutan parameter sama dengan di Model
            if (Review::create($this->conn, $user_id, $place_id, $rating_wifi, $rating_colokan, $comment)) {
                // Berhasil
                echo "<script>alert('Review berhasil dikirim! 🔥'); window.location.href='index.php';</script>";
            } else {
                // Gagal
                echo "<script>alert('Gagal menyimpan review.'); window.location.href='index.php';</script>";
            }
        }
    }

    // 5. DELETE: Fitur Hapus (Admin & Pemilik Sendiri)
    public function delete() { 
        
        // 1. Cek Login dulu
        if (!isset($_SESSION['user_id'])) {
             echo "<script>alert('Login dulu bos!'); window.location.href='index.php';</script>";
             return;
        }

        // 2. Cek apakah ada ID review yang dikirim
        if (isset($_POST['review_id'])) {
            $review_id = $_POST['review_id'];
            
            // Ambil data user yang sedang login
            $current_user_id = $_SESSION['user_id'];
            $current_role    = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

            // 3. CEK DULU: Siapa pemilik review ini?
            $targetReview = Review::getById($this->conn, $review_id);

            if (!$targetReview) {
                echo "<script>alert('Review tidak ditemukan!'); window.location.href='index.php';</script>";
                return;
            }

            // 4. LOGIKA VALIDASI: Boleh hapus jika (ADMIN) atau (PEMILIK REVIEW)
            // $targetReview['user_id'] adalah ID pembuat review dari database
            if ($current_role === 'admin' || $targetReview['user_id'] == $current_user_id) {
                
                // Eksekusi Hapus
                if (Review::delete($this->conn, $review_id)) {
                    echo "<script>
                        alert('Review berhasil dihapus! 🗑️'); 
                        window.location.href='index.php';
                    </script>";
                } else {
                    echo "<script>alert('Gagal menghapus review.'); window.location.href='index.php';</script>";
                }

            } else {
                // Jika bukan admin dan bukan pemilik
                echo "<script>
                    alert('Eits! Kamu tidak berhak menghapus komentar orang lain.'); 
                    window.location.href='index.php';
                </script>";
            }
        }
    }
}