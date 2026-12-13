</main>
<footer class="footer">
  &copy; <?= date('Y') ?> DracinKu
  <?php if (empty($_SESSION['admin_id'])): ?>
    · <a href="<?= $base ?? '' ?>login.php" style="color:#555">zahratuljannah</a>
  <?php endif; ?>
</footer>
<script src="<?= $base ?? '' ?>assets/js/script.js"></script>
</body>
</html>