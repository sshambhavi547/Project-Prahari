<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = 'Terms & Conditions - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / Terms &amp; Conditions</nav>
<h1>Terms &amp; Conditions</h1>
<p>By accessing and using the Prahari web application, you agree to the following terms.</p>
<h2>Eligibility &amp; Accounts</h2>
<p>Access is restricted to registered PWD officials and empanelled contractors. Credentials are personal and must not be shared. Users are responsible for all activity under their login.</p>
<h2>Acceptable Use</h2>
<p>Users shall not attempt to bypass security controls, submit false tender information, or use the platform for any unlawful purpose.</p>
<h2>Availability</h2>
<p>While we aim for high availability, scheduled maintenance windows may be announced in advance on the homepage.</p>
<h2>Amendments</h2>
<p>These terms may be revised from time to time; the "Last Updated" date at the foot of this page reflects the latest revision.</p>
<p><?php echo t('last_updated'); ?>: <time datetime="<?php echo SITE_LAST_UPDATED; ?>"><?php echo date('d F Y', strtotime(SITE_LAST_UPDATED)); ?></time></p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
