<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = 'Content Review & Archival Policy - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / Content Review &amp; Archival Policy</nav>
<h1>Content Review, Moderation &amp; Archival Policy</h1>
<h2>Content Contribution &amp; Approval (CMAP)</h2>
<p>All content published on this website is drafted by the department's content team and approved by the Web Information Manager before going live, to ensure accuracy and freedom from offensive or discriminatory language.</p>
<h2>Content Review (CRP)</h2>
<p>Pages are reviewed at least once every six months. The review date is reflected in each page's "Last Updated" timestamp.</p>
<h2>Archival (CAP)</h2>
<p>Announcements, tenders, and recruitment notices that have passed their validity date are moved to the <a href="<?php echo BASE_URL; ?>/sitemap.php">Archive section</a> (linked from Sitemap) rather than being deleted outright, so historical records remain traceable.</p>
<h2>Simultaneous Bilingual Updates</h2>
<p>Content is maintained through a single bilingual string source so that English and Hindi versions of every page are updated together, avoiding stale translations.</p>
<p><?php echo t('last_updated'); ?>: <time datetime="<?php echo SITE_LAST_UPDATED; ?>"><?php echo date('d F Y', strtotime(SITE_LAST_UPDATED)); ?></time></p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
