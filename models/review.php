<?php
class Review {
    
    // FUNGSI UNTUK MENGAMBIL SEMUA REVIEW (Sesuai tempatnya)
    public static function getAll($conn) {
        // Kita join dengan tabel users untuk dapat nama usernya
        $query = "SELECT r.*, u.username 
                  FROM reviews r 
                  LEFT JOIN users u ON r.user_id = u.id 
                  ORDER BY r.created_at DESC";
        
        $result = mysqli_query($conn, $query);
        $data = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        
        return $data; // Kembalikan sebagai Array
    }

    // FUNGSI BARU: UNTUK MENYIMPAN REVIEW (CREATE)
    public static function create($conn, $user_id, $place_id, $wifi, $colokan, $comment) {
        // Siapkan Query Insert
        // Pastikan nama kolom (rating_wifi, rating_colokan) sesuai dengan database kamu
        $query = "INSERT INTO reviews (user_id, place_id, rating_wifi, rating_colokan, comment, created_at) 
                  VALUES (?, ?, ?, ?, ?, NOW())";
        
        $stmt = mysqli_prepare($conn, $query);
        
        // Binding parameter (i=integer, s=string)
        // user_id(i), place_id(i), wifi(i), colokan(s), comment(s)
        mysqli_stmt_bind_param($stmt, "iiiss", $user_id, $place_id, $wifi, $colokan, $comment);
        
        if (mysqli_stmt_execute($stmt)) {
            return true;
        } else {
            // Cek error kalau gagal
            echo "Error SQL: " . mysqli_error($conn);
            return false;
        }
    }

    // FUNGSI HAPUS (DELETE)
    public static function delete($conn, $id) {
        $query = "DELETE FROM reviews WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        return mysqli_stmt_execute($stmt);
    }

    // Tambahkan ini di dalam class Review (file models/review.php)

    // FUNGSI BARU: AMBIL 1 REVIEW BERDASARKAN ID (Untuk Cek Kepemilikan)
    public static function getById($conn, $id) {
        $query = "SELECT * FROM reviews WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }
}
?>