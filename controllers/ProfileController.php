<?php
include_once 'models/user.php';

class ProfileController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. FUNGSI MENAMPILKAN HALAMAN PROFIL
    public function index() {
        // Cek Login dulu (Wajib!)
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php"); // Tendang ke home kalau belum login
            exit;
        }

        // Ambil data user terbaru dari database
        $user = User::getById($this->conn, $_SESSION['user_id']);
        
        // Panggil View (Tampilan)
        include 'view/profile.php';
    }

    // 2. FUNGSI UPDATE DATA (PROSES SIMPAN)
    public function update() {
        // Cek apakah ada data yang dikirim via POST?
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $avatar = null;

            // --- LOGIKA UPLOAD FOTO ---
            // Cek apakah user mengupload file foto?
            if (!empty($_FILES['foto']['name'])) {
                $targetDir = "assets/gambar/profiles/";
                
                // Buat folder 'profiles' otomatis jika belum ada
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                // Ganti nama file pake waktu (time) biar gak bentrok
                $fileName = time() . '_' . basename($_FILES["foto"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                
                // Pindahkan file dari folder sementara ke folder tujuan
                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFilePath)) {
                    $avatar = $fileName; // Simpan nama filenya aja
                }
            }

            // Panggil Model User buat update ke database
            if (User::update($this->conn, $id, $username, $email, $avatar)) {
                // Update Session Username biar nama di pojok kanan atas langsung berubah
                $_SESSION['username'] = $username;
                
                echo "<script>
                    alert('Profil berhasil diupdate! ✨'); 
                    window.location.href='index.php?page=profile';
                </script>";
            } else {
                echo "<script>
                    alert('Gagal update profil.'); 
                    window.location.href='index.php?page=profile';
                </script>";
            }
        }
    }
}
?>