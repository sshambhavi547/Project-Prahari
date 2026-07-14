<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = 'Security Policy - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / Security Policy</nav>
<h1>Security Policy</h1>
<p>Prahari is developed and hosted in line with CERT-In / STQC empanelled auditor recommendations, applicable to all Government of Uttar Pradesh web applications.</p>
<h2>Measures in Place</h2>
<ul>
  <li>Security audit and clearance certificate obtained prior to hosting in production</li>
  <li>Encrypted transport (HTTPS/TLS) for all pages, including login</li>
  <li>Password hashing (never stored in plain text)</li>
  <li>Role-based access control for Contractor and PWD user types</li>
  <li>Periodic re-audit and vulnerability assessment</li>
</ul>
<h2>Reporting a Security Issue</h2>
<p>If you discover a vulnerability, please report it responsibly via the <a href="<?php echo BASE_URL; ?>/feedback.php">Feedback</a> form or by emailing the Help Desk on the <a href="<?php echo BASE_URL; ?>/contact.php">Contact Us</a> page. Do not publicly disclose vulnerabilities before they are resolved.</p>
<p><?php echo t('last_updated'); ?>: <time datetime="<?php echo SITE_LAST_UPDATED; ?>"><?php echo date('d F Y', strtotime(SITE_LAST_UPDATED)); ?></time></p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
