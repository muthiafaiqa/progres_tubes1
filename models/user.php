<?php
class User {
    public static function login($conn, $username, $password) {
        $query = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            // Cek password manual (123)
            if ($password == $data['password']) {
                return $data;
            }
        }
        return false;
    }
}
?>