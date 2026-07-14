</main>

<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-col">
      <h2><?php echo t('wim_heading'); ?></h2>
      <!-- Ref 5.4.1: nominated Web Information Manager, published with details -->
      <p>Mr. Uday Kumar<br>
      Web Information Manager, UPPWD<br>
      Email: <a href="mailto:<?php echo SUPPORT_EMAIL; ?>"><?php echo SUPPORT_EMAIL; ?></a><br>
      Phone: <?php echo SUPPORT_PHONE; ?></p>
    </div>

    <div class="footer-col">
      <h2>Quick Links</h2>
      <ul>
        <li><a href="<?php echo BASE_URL; ?>/about.php"><?php echo t('nav_about'); ?></a></li>
        <li><a href="<?php echo BASE_URL; ?>/contact.php"><?php echo t('nav_contact'); ?></a></li>
        <li><a href="<?php echo BASE_URL; ?>/feedback.php"><?php echo t('nav_feedback'); ?></a></li>
        <li><a href="<?php echo BASE_URL; ?>/sitemap.php"><?php echo t('nav_sitemap'); ?></a></li>
        <li><a href="<?php echo BASE_URL; ?>/help.php"><?php echo t('nav_help'); ?></a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h2>Policies</h2>
      <!-- Ref 5.4.3: full policy set published -->
      <ul>
        <li><a href="<?php echo BASE_URL; ?>/privacy-policy.php">Privacy Policy</a></li>
        <li><a href="<?php echo BASE_URL; ?>/security-policy.php">Security Policy</a></li>
        <li><a href="<?php echo BASE_URL; ?>/copyright-policy.php">Copyright Policy</a></li>
        <li><a href="<?php echo BASE_URL; ?>/hyperlinking-policy.php">Hyperlinking Policy</a></li>
        <li><a href="<?php echo BASE_URL; ?>/terms.php">Terms &amp; Conditions</a></li>
        <li><a href="<?php echo BASE_URL; ?>/content-policy.php">Content Review &amp; Archival Policy</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h2>Connect</h2>
      <ul class="social-links">
        <!-- Ref 5.1.24: social media integration -->
        <li><a href="https://twitter.com/uppwd" target="_blank" rel="noopener noreferrer" onclick="return confirmExternal(this)" aria-label="UPPWD on Twitter/X (opens in new window)">Twitter / X</a></li>
        <li><a href="https://facebook.com/uppwd" target="_blank" rel="noopener noreferrer" onclick="return confirmExternal(this)" aria-label="UPPWD on Facebook (opens in new window)">Facebook</a></li>
        <li><a href="https://youtube.com/uppwd" target="_blank" rel="noopener noreferrer" onclick="return confirmExternal(this)" aria-label="UPPWD on YouTube (opens in new window)">YouTube</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p><?php echo t('footer_copyright'); ?>.</p>
    <p><?php echo t('last_updated'); ?>: <time datetime="<?php echo SITE_LAST_UPDATED; ?>"><?php echo date('d F Y', strtotime(SITE_LAST_UPDATED)); ?></time></p>
    <p class="small"><?php echo t('footer_designed'); ?>. Website is hosted on the gov.in domain.</p>
  </div>
</footer>

<div id="external-link-dialog" class="modal" role="dialog" aria-modal="true" aria-labelledby="ext-link-title" hidden>
  <div class="modal-content">
    <h2 id="ext-link-title">Leaving this website</h2>
    <p id="ext-link-message"></p>
    <div class="modal-actions">
      <button type="button" id="ext-link-cancel">Cancel</button>
      <a href="#" id="ext-link-continue" target="_blank" rel="noopener noreferrer" class="btn-primary">Continue</a>
    </div>
  </div>
</div>

<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
