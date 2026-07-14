<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = 'Hyperlinking Policy - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / Hyperlinking Policy</nav>
<h1>Hyperlinking Policy</h1>
<p>This website contains links to other government and, occasionally, non-government websites for the convenience of users.</p>
<h2>Links to External Sites</h2>
<p>Every link that leads outside the gov.in domain is marked with an external-link icon and triggers a confirmation notice before the user is taken away from this site. The Public Works Department is not responsible for the content, accuracy, or availability of external websites.</p>
<h2>Links to Government Sites</h2>
<p>Links to other Government of India or Government of Uttar Pradesh websites (such as the National Portal) may open in a new browser window, as indicated by the link text.</p>
<h2>Accuracy Checks</h2>
<p>Hyperlinked content is periodically reviewed by the content moderation team to check for broken links and to ensure accuracy of linked information, as part of our Content Review Policy.</p>
<p><?php echo t('last_updated'); ?>: <time datetime="<?php echo SITE_LAST_UPDATED; ?>"><?php echo date('d F Y', strtotime(SITE_LAST_UPDATED)); ?></time></p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
