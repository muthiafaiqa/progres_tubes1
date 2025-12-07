<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
        console.log("Status Login:", isLoggedIn); // Cek di Console F12
    </script>
    
<footer class="volt-footer">
        &copy; 2025 <strong>VOLT Project</strong>. Hak Cipta Dilindungi.
    </footer>

    <script src="assets/script.js"></script>
</body>
</html>