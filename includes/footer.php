<?php
declare(strict_types=1);

$baseDepth = $baseDepth ?? 0;
$base = yolanda_base($baseDepth);
$homeHref = $base . 'index.php';
?>
  <footer class="site-footer">
    <div class="container footer-main">
      <a href="<?= yolanda_e($homeHref) ?>" class="footer-brand">YOLANDA NEBDI</a>
      <p class="footer-tagline">
        Author of Chosen On Purpose — Inspiring Women to Rise, Heal, and Embrace Their Worth.
      </p>
      <a href="mailto:yolandanebdidummy@gmail.com" class="footer-email">
        yolandanebdidummy@gmail.com
      </a>

      <div class="footer-socials" aria-label="Footer Social Media Links">
        <a href="#" class="footer-social-link" aria-label="Facebook">
          <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.15 20V10.88H10.21L10.67 7.32H7.15V5.05C7.15 4.02 7.44 3.32 8.91 3.32H10.8V0.14C10.47 0.09 9.35 0 8.05 0C5.33 0 3.47 1.66 3.47 4.7V7.32H0.4V10.88H3.47V20H7.15Z" fill="currentColor"/>
          </svg>
        </a>
        <a href="#" class="footer-social-link" aria-label="Instagram">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="2.25" y="2.25" width="19.5" height="19.5" rx="5.25" stroke="currentColor" stroke-width="2"/>
            <circle cx="12" cy="12" r="4.25" stroke="currentColor" stroke-width="2"/>
            <circle cx="17.5" cy="6.5" r="1.25" fill="currentColor"/>
          </svg>
        </a>
        <a href="#" class="footer-social-link" aria-label="LinkedIn">
          <svg width="19" height="19" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4.47 2.25C4.47 3.49 3.47 4.5 2.23 4.5C1 4.5 0 3.49 0 2.25C0 1.01 1 0 2.23 0C3.47 0 4.47 1.01 4.47 2.25ZM4.5 6.25H0V20H4.5V6.25ZM11.67 6.25H7.2V20H11.67V12.78C11.67 8.76 16.86 8.43 16.86 12.78V20H20V11.29C20 4.51 12.69 4.76 11.67 8.1V6.25Z" fill="currentColor"/>
          </svg>
        </a>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        <p class="footer-copyright">&copy; <?= date('Y') ?> Yolanda Nebdi. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="<?= yolanda_e($base) ?>script.js"></script>
</body>
</html>
