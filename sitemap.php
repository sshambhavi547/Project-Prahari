<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = t('sitemap_heading') . ' - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / <?php echo t('sitemap_heading'); ?></nav>

<h1><?php echo t('sitemap_heading'); ?></h1>

<h2>Main Pages</h2>
<ul>
  <li><a href="<?php echo BASE_URL; ?>/login.php">Login</a></li>
  <li><a href="<?php echo BASE_URL; ?>/about.php">About Us</a></li>
  <li><a href="<?php echo BASE_URL; ?>/contact.php">Contact Us</a></li>
  <li><a href="<?php echo BASE_URL; ?>/feedback.php">Feedback</a></li>
  <li><a href="<?php echo BASE_URL; ?>/help.php">Help</a></li>
</ul>

<h2>Application (after login)</h2>
<ul>
  <li><a href="<?php echo BASE_URL; ?>/dashboard.php">Dashboard</a></li>
</ul>

<h2>Policies</h2>
<ul>
  <li><a href="<?php echo BASE_URL; ?>/privacy-policy.php">Privacy Policy</a></li>
  <li><a href="<?php echo BASE_URL; ?>/security-policy.php">Security Policy</a></li>
  <li><a href="<?php echo BASE_URL; ?>/copyright-policy.php">Copyright Policy</a></li>
  <li><a href="<?php echo BASE_URL; ?>/hyperlinking-policy.php">Hyperlinking Policy</a></li>
  <li><a href="<?php echo BASE_URL; ?>/terms.php">Terms &amp; Conditions</a></li>
  <li><a href="<?php echo BASE_URL; ?>/content-policy.php">Content Review &amp; Archival Policy</a></li>
</ul>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
