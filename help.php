<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
$pageTitle = t('nav_help') . ' - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / <?php echo t('nav_help'); ?></nav>

<h1>Prahari Help and How-To Section</h1>
<p>Find quick links to FAQs and how-to videos below. Every downloadable file lists its title, format, size and purpose, as required under GIGW 3.0.</p>

<h2>Frequently Asked Questions</h2>
<p><a href="#faq">FAQ</a> — common questions about login, tender submission and DSC usage.</p>

<h2>How-to Videos</h2>
<ul class="doc-list">
  <li>
    <a href="<?php echo BASE_URL; ?>/downloads/how-to-contractors.mp4">How-to Video for Contractors</a>
    <div class="file-meta">Format: MP4 · Size: 24 MB · Duration: 6 min · Captions available (Hindi/English)</div>
  </li>
  <li>
    <a href="<?php echo BASE_URL; ?>/downloads/how-to-pwd-users.mp4">How-to Video for PWD Users</a>
    <div class="file-meta">Format: MP4 · Size: 21 MB · Duration: 5 min · Captions available (Hindi/English)</div>
  </li>
</ul>

<h2>Digital Signature Certificate (DSC) Guides</h2>
<ul class="doc-list">
  <li>
    <a href="<?php echo BASE_URL; ?>/downloads/dsc-contractors.pdf">DSC Related Functionality for Contractors</a>
    <div class="file-meta">Format: PDF · Size: 1.2 MB · Purpose: Step-by-step DSC registration and signing guide for contractors · Language: English</div>
  </li>
  <li>
    <a href="<?php echo BASE_URL; ?>/downloads/dsc-tender-clerk.pdf">DSC Related Functionality for Tender Clerk</a>
    <div class="file-meta">Format: PDF · Size: 980 KB · Purpose: DSC workflow for tender clerk role · Language: English</div>
  </li>
  <li>
    <a href="<?php echo BASE_URL; ?>/downloads/dsc-se-ee.pdf">DSC Related Functionality for SE and EE</a>
    <div class="file-meta">Format: PDF · Size: 1.1 MB · Purpose: DSC approval workflow for Superintending/Executive Engineers · Language: English</div>
  </li>
</ul>

<h2 id="faq">FAQ</h2>
<details>
  <summary>I forgot my password. What do I do?</summary>
  <p>Contact the IT Help Desk listed on the <a href="<?php echo BASE_URL; ?>/contact.php">Contact Us</a> page with your registered username.</p>
</details>
<details>
  <summary>My DSC is not detected on login.</summary>
  <p>Ensure your DSC token drivers are installed and the token is plugged in before clicking Login. See the relevant DSC guide above for your role.</p>
</details>

<p>Still need help? Use the <a href="<?php echo BASE_URL; ?>/feedback.php">Feedback</a> form and we will respond within 3 working days.</p>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
