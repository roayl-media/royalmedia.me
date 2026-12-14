<footer id="contact">
  <div class="footer-inner">
    <div class="contact">
      <h2>CONTACT US</h2>
      <a href="mailto:info@royalmedia.me">info@royalmedia.me</a>
      <small>© <?= date('Y') ?>. All rights reserved.</small>
    </div>
    <section class="instagram" aria-label="Royal Media on Instagram">
      <a href="https://www.instagram.com/royalmediakw/" target="_blank" rel="noopener noreferrer">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <rect x="2" y="2" width="20" height="20" rx="6"/>
          <circle cx="12" cy="12" r="4.5"/>
          <circle cx="18" cy="6" r="1" fill="currentColor" stroke="none"/>
        </svg>
        @royalmediakw <span aria-hidden="true">↗</span>
      </a>
      <div class="post-strip" tabindex="0" role="region" aria-label="Recent Instagram posts">
        <?php foreach (['Latest posts', 'More posts'] as $label): ?>
          <div class="post-row">
            <iframe title="<?= $label ?> from @royalmediakw" loading="lazy"
                    src="https://www.instagram.com/royalmediakw/embed/"
                    width="540" height="582" scrolling="no" tabindex="-1"></iframe>
          </div>
        <?php endforeach ?>
      </div>
    </section>
  </div>
</footer>
<script>
// Keep Instagram's three-column viewport fixed as the footer resizes.
const rows = document.querySelectorAll('.post-row');
const resizeRows = () => rows.forEach(row => {
  row.querySelector('iframe').style.transform = 'scale(' + row.clientWidth / 540 + ')';
});
resizeRows();
new ResizeObserver(resizeRows).observe(document.querySelector('.post-strip'));
</script>
</body>
</html>
