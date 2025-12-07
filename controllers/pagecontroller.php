<?php
// Panggil Model Review (Biar dia kenal siapa itu Review)
include_once 'models/review.php'; 
include_once 'models/place.php';

class PageController {
    
    public function home($conn) {
        
        //QUERY DASAR (Ambil Semua Data)
        $sql = "SELECT * FROM places";
        $conditions = []; // Penampung syarat filter

        //(Kategori)
        if (isset($_GET['filter'])) {
            if ($_GET['filter'] == 'wifi') {
                // Cari yang wifi-nya mengandung kata 'Mbps' atau rating tinggi
                $conditions[] = "(wifi_rating LIKE '%Mbps%' OR wifi_rating = '5')";
            } 
            elseif ($_GET['filter'] == 'colokan') {
                // Cari yang colokannya 'Banyak'
                $conditions[] = "power_rating = 'Banyak'";
            }
        }

        // Gabungkan Filter ke Query (Jika ada filter)
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        // 3. CEK SORTING (Trending)
        if (isset($_GET['sort']) && $_GET['sort'] == 'trending') {
            // Urutkan dari ID Terbesar (Paling Baru) atau Rating Tertinggi
            $sql .= " ORDER BY id DESC"; 
        }

        // 4. EKSEKUSI QUERY
        $places = mysqli_query($conn, $sql);

        // 5. Ambil Data Review (Supaya tidak error di view)
        $reviews = Review::getAll($conn);

        // 6. Tampilkan View
        include 'view/home.php';
    }

    public function about() {
        include 'view/about.php';
    }

    public function deletePlace($conn) {
        // 1. Cek Login & Role Admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            echo "<script>alert('Akses Ditolak! Hanya Admin yang boleh hapus.'); window.location.href='index.php';</script>";
            return;
        }

        // 2. Cek apakah ada request POST hapus
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_id'])) {
            $id = $_POST['place_id'];

            // 3. Panggil Model untuk Hapus
            if (Place::delete($conn, $id)) {
                echo "<script>alert('Tempat berhasil dihapus! 🗑️'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Gagal menghapus tempat.'); window.location.href='index.php';</script>";
            }
        }
    }
}
?>