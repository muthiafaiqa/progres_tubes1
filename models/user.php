<?php
class User {
    // 1. FUNGSI REGISTER (Tetap pakai array $data karena belum dipanggil di controller)
    public static function register($conn, $data) {
        $username = $data['username'];
        $email = $data['email'];
        // Password di-hash (dienkripsi) biar aman
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password);
        
        return mysqli_stmt_execute($stmt);
    }

    // 2. FUNGSI LOGIN (SUDAH DIPERBAIKI ✅)
    // Sekarang menerima $username dan $password secara langsung
    public static function login($conn, $username, $password) {
        
        // Cari user berdasarkan username ATAU email
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $username, $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        // Cek apakah user ditemukan?
        if ($row = mysqli_fetch_assoc($result)) {
            // Cek Password (Verifikasi Hash)
            // Catatan: Ini hanya berhasil jika password di database sudah di-hash
            if (password_verify($password, $row['password'])) {
                return $row;
            }
            // Opsi cadangan: Kalau password di DB masih polos (belum di-hash)
            // Hapus bagian else if ini kalau nanti semua user sudah pakai hash
            else if ($password === $row['password']) {
                return $row;
            }
        }
        return false;
    }

    // 3. FUNGSI AMBIL DATA PROFIL
    public static function getById($conn, $id) {
        $query = "SELECT * FROM users WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // 4. FUNGSI UPDATE PROFIL
    public static function update($conn, $id, $username, $email, $avatar = null) {
        if ($avatar) {
            $query = "UPDATE users SET username = ?, email = ?, avatar = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "sssi", $username, $email, $avatar, $id);
        } else {
            $query = "UPDATE users SET username = ?, email = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ssi", $username, $email, $id);
        }
        return mysqli_stmt_execute($stmt);
    }
}
?>