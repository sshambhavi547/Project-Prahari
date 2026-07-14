<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = 'Privacy Policy - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / Privacy Policy</nav>
<h1>Privacy Policy</h1>
<p>This Privacy Policy applies to the Prahari web application operated by the Public Works Department, Government of Uttar Pradesh.</p>
<h2>Information We Collect</h2>
<p>We collect login credentials, contractor registration details, tender submission data, and feedback submitted voluntarily through this website. DSC-related metadata is used solely for signature verification and is not stored beyond what is legally required.</p>
<h2>How We Use Information</h2>
<p>Information is used exclusively for tender processing, contractor verification, communication regarding department services, and improving this website. We do not sell or share personal data with third parties for marketing purposes.</p>
<h2>Data Security</h2>
<p>This website uses HTTPS, access-controlled hosting, and periodic security audits as described in our <a href="<?php echo BASE_URL; ?>/security-policy.php">Security Policy</a>.</p>
<h2>Your Rights</h2>
<p>You may request access to, correction of, or removal of your data by contacting the Web Information Manager listed on the <a href="<?php echo BASE_URL; ?>/contact.php">Contact Us</a> page.</p>
<p><?php echo t('last_updated'); ?>: <time datetime="<?php echo SITE_LAST_UPDATED; ?>"><?php echo date('d F Y', strtotime(SITE_LAST_UPDATED)); ?></time></p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
