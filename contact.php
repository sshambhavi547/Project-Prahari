<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = t('contact_heading') . ' - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / <?php echo t('contact_heading'); ?></nav>

<h1><?php echo t('contact_heading'); ?></h1>

<table>
  <caption>Key functionaries</caption>
  <thead>
    <tr><th scope="col">Name</th><th scope="col">Designation</th><th scope="col">Email</th><th scope="col">Phone</th></tr>
  </thead>
  <tbody>
    <tr><td>Mr. Uday Kumar</td><td>Web Information Manager</td><td><a href="mailto:<?php echo SUPPORT_EMAIL; ?>"><?php echo SUPPORT_EMAIL; ?></a></td><td><?php echo SUPPORT_PHONE; ?></td></tr>
    <tr><td>R. K. Sharma</td><td>Executive Engineer, PWD Circle</td><td><a href="mailto:ee-pwd@uppwd.gov.in">ee-pwd@uppwd.gov.in</a></td><td>+91-522-XXXXXXX</td></tr>
    <tr><td>IT Help Desk</td><td>Prahari Technical Support</td><td><a href="mailto:helpdesk-prahari@uppwd.gov.in">helpdesk-prahari@uppwd.gov.in</a></td><td>1800-XXX-XXXX (toll-free)</td></tr>
  </tbody>
</table>

<h2>Postal Address</h2>
<address>
  Public Works Department Headquarters<br>
  Vibhagiya Karyalaya, Lucknow - 226001<br>
  Uttar Pradesh, India
</address>

<p>For grievances or system issues, please use the <a href="<?php echo BASE_URL; ?>/feedback.php"><?php echo t('nav_feedback'); ?></a> form so your query is logged and tracked.</p>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
