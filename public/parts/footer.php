<footer id="contact">
  <div class="footer-inner">
    <div class="contact">
      <h2>CONTACT US</h2>
      <a href="mailto:info@royalmedia.me">info@royalmedia.me</a>
      <small>© <?= date('Y') ?>. All rights reserved.</small>
    </div>
    <div class="gallery">
      <?php for ($i=0; $i<14; ++$i): ?>
        <img src="assets/thumb-<?= $i ?>.webp" alt="" loading="lazy">
      <?php endfor ?>
    </div>
  </div>
</footer>
</body>
</html>
