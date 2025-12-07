<?php
class Place {
    // Fungsi untuk mengambil 3 tempat teratas (Teaser)
    public static function getFeatured($conn) {
        $query = "SELECT * FROM places LIMIT 3";
        $result = mysqli_query($conn, $query);
        return $result; // Kembalikan data mentah
    }

    // Fungsi untuk mengambil semua tempat (Nanti buat halaman explore)
    public static function getAll($conn) {
        $query = "SELECT * FROM places";
        $result = mysqli_query($conn, $query);
        return $result;
    }

    public static function delete($conn, $id) {
        // Hapus data berdasarkan ID
        $query = "DELETE FROM places WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            return true;
        } else {
            return false;
        }
    }
}
?>