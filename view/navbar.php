<?php
$sudahLogin = isset($_SESSION['user_id']);
?>

<nav class="volt-navbar">
    <ul>
        <li>
            <a href="index.php" class="logo">
                <i class="fa-solid fa-bolt text-accent"></i> VOLT.
            </a>
        </li>

        <li class="d-none d-md-block">
            <a href="<?= $sudahLogin ? 'index.php' : '#' ?>" 
               class="link" 
               onclick="<?= $sudahLogin ? '' : "openModal('login')" ?>">
               Explore
            </a>
        </li>

        <li class="d-none d-md-block dropdown">
            <a href="#" class="link dropdown-toggle" 
               <?= $sudahLogin ? 'data-bs-toggle="dropdown"' : 'onclick="openModal(\'login\')"' ?> 
               aria-expanded="false">
                Kategori
            </a>
            <ul class="dropdown-menu shadow border-0 mt-2">
                <li><a class="dropdown-item" href="index.php?filter=wifi"><i class="fa-solid fa-wifi text-primary me-2"></i> WiFi Kenceng 🚀</a></li>
                <li><a class="dropdown-item" href="index.php?filter=colokan"><i class="fa-solid fa-plug text-warning me-2"></i> Colokan Banyak ⚡</a></li>
            </ul>
        </li>

        <li class="d-none d-md-block">
            <a href="<?= $sudahLogin ? 'index.php?sort=trending' : '#' ?>" 
               class="link" 
               onclick="<?= $sudahLogin ? '' : "openModal('login')" ?>">
               Trending 🔥
            </a>
        </li>

        <?php if ($sudahLogin): ?>
            
            <li class="d-none d-md-block">
                <a href="#" class="link btn-add-spot" onclick="openAddSpotModal()">
                    <i class="fa-solid fa-plus-circle"></i> Tambah Spot
                </a>
            </li>

            <li>
                <div class="dropdown">
                    <a href="#" class="link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="color: var(--volt-accent) !important;">
                        <i class="fa-solid fa-user-circle"></i> Halo, <?= $_SESSION['username']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-3 border-0 shadow">
                        <li><a class="dropdown-item" href="#">Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="index.php?page=auth_logout">Logout</a></li>
                    </ul>
                </div>
            </li>

        <?php else: ?>
            
            <li id="nav-auth-item">
                <a href="#" class="link" id="btn-login" onclick="openModal('login')">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk / Daftar
                </a>
            </li>

        <?php endif; ?>
        </ul>
</nav>