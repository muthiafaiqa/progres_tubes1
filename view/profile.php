<?php include 'view/header.php'; ?>
<?php include 'view/navbar.php'; ?>

<div class="profile-container">
    
    <div class="profile-left">
        <form action="index.php?page=profile_update" method="POST" enctype="multipart/form-data" style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            
            <div class="profile-img-box">
                <?php 
                    $foto = !empty($user['avatar']) ? "assets/gambar/profiles/" . $user['avatar'] : "https://ui-avatars.com/api/?name=" . urlencode($user['username']) . "&background=random&size=150";
                ?>
                <img src="<?= $foto; ?>" id="previewFoto">
            </div>

            <label for="fileUpload" class="btn-upload-custom">
                <i class="fa-solid fa-camera"></i> Ganti Foto
            </label>
            <input type="file" id="fileUpload" name="foto" style="display: none;" onchange="previewImage(this)" accept="image/*">
            
            <h5 class="mt-3 mb-0 fw-bold"><?= htmlspecialchars($user['username']); ?></h5>
            <p style="font-size: 13px; opacity: 0.8;">Member Sejak Lama</p>
    </div>

    <div class="profile-right">
        <h2 class="profile-title">Edit Profil</h2>

        <div class="form-group-custom">
            <label class="form-label-custom">Username</label>
            <input type="text" name="username" class="custom-input" value="<?= htmlspecialchars($user['username']); ?>" required>
        </div>

        <div class="form-group-custom">
            <label class="form-label-custom">Email Address</label>
            <input type="email" name="email" class="custom-input" value="<?= htmlspecialchars($user['email']); ?>" required>
        </div>

        <button type="submit" class="btn-save-custom">
            <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
        </button>
        
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewFoto').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'view/footer.php'; ?>