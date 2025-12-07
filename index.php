<?php
if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_data'])) {
    $data = explode('|', $_COOKIE['user_data']); // Pecah data (ID & Role)
    $_SESSION['user_id'] = $data[0];
    $_SESSION['role'] = $data[1];
    $_SESSION['login'] = true;
}
session_start();
require_once 'config/database.php';
require_once 'controllers/pagecontroller.php';
require_once 'controllers/AuthController.php'; // <--- BARU: Panggil Auth
require_once 'controllers/reaviewcontroller.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$pageController = new PageController($db);
switch ($page) {
    case 'home':
        $controller = new pagecontroller();
        $controller->home($conn); 
        break;

    // KASUS BARU: SAAT TOMBOL LOGIN DITEKAN
    case 'auth_login':
        $auth = new AuthController();
        $auth->login($conn);
        break;

    case 'auth_register':
        $auth = new AuthController();
        $auth->register($conn); // Panggil fungsi register
        break;
    
    case 'auth_logout':
        $auth = new AuthController();
        $auth->logout($conn);
        break;
    
    case 'review_delete':
        $review = new reaviewcontroller($conn);
        $review->delete();
        break;
    
    case 'review_store':
        // Panggil Controller
        $review = new reaviewcontroller($conn);
        // Jalankan perintah simpan
        $review->store();
        break;

    case 'place_delete':
        $pageController->deletePlace($conn);
        break;
    default:
        echo "<center><h1>404 - Halaman Tidak Ditemukan</h1></center>";
        break;
}
?>