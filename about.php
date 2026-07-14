<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = t('about_heading') . ' - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / <?php echo t('about_heading'); ?></nav>

<h1><?php echo t('about_heading'); ?></h1>

<p>The Public Works Department (PWD), Government of Uttar Pradesh, is responsible for the planning, construction and maintenance of roads, bridges and government buildings across the state. <strong>Prahari</strong> is PWD's digital platform for contractor registration, tender lifecycle management, and Digital Signature Certificate (DSC) enabled submissions.</p>

<h2>What Prahari does</h2>
<ul>
  <li>Contractor and PWD official login with role-based dashboards</li>
  <li>Tender publishing, submission, and status tracking</li>
  <li>DSC-based signing for tender clerks, SE/EE, and contractors</li>
  <li>Certificate and document management</li>
</ul>

<h2>Department Contact</h2>
<address>
  Public Works Department (Lok Nirman Vibhag)<br>
  Government of Uttar Pradesh<br>
  Vibhagiya Karyalaya, Lucknow, Uttar Pradesh
</address>

<p>This information is maintained by the Web Information Manager and reviewed periodically. See our <a href="<?php echo BASE_URL; ?>/contact.php">Contact Us</a> page for department-wise contacts.</p>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
