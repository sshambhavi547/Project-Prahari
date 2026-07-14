<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = 'Copyright Policy - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / Copyright Policy</nav>
<h1>Copyright Policy</h1>
<p>Material featured on this website, including text, graphics, and the Prahari logo, is the intellectual property of the Public Works Department, Government of Uttar Pradesh, unless otherwise indicated.</p>
<h2>Permitted Use</h2>
<p>Content may be reproduced free of charge for non-commercial, informational, or educational purposes provided the source is duly acknowledged. Reproduction for commercial purposes requires prior written permission from the Web Information Manager.</p>
<h2>Third-Party Content</h2>
<p>Where any document or image not owned by the department is reproduced, its source is credited at the point of use. Due permission is obtained before publishing any copyright-protected material.</p>
<h2>Emblem &amp; State Symbols</h2>
<p>The State Emblem is used strictly per Government of India and Government of Uttar Pradesh guidelines and may not be reproduced without authorisation.</p>
<p><?php echo t('last_updated'); ?>: <time datetime="<?php echo SITE_LAST_UPDATED; ?>"><?php echo date('d F Y', strtotime(SITE_LAST_UPDATED)); ?></time></p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
