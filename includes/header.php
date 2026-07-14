<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/strings.php';
$lang = current_lang();
$pageTitle = $pageTitle ?? t('site_title');
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>"> <!-- Ref 5.2.38: default human language programmatically determined -->
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<meta name="description" content="Prahari - Contractor & Tender Management System, Public Works Department, Government of Uttar Pradesh.">
<meta name="keywords" content="Prahari, PWD, UPPWD, Uttar Pradesh, tender, contractor, public works">
<meta name="author" content="Public Works Department, Government of Uttar Pradesh">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
<link rel="icon" href="<?php echo BASE_URL; ?>/assets/images/favicon.png">
</head>
<body>

<!-- Ref 5.2.27: bypass block / skip link -->
<a class="skip-link" href="#main-content"><?php echo t('skip_link'); ?></a>

<div id="lang-announcement" role="status" aria-live="polite" class="sr-only"></div>

<header class="site-header">
  <div class="header-top">
    <div class="header-branding">
      <!-- Ref 5.1.1: emblem/logo in proper ratio, prominently displayed -->
      <img src="<?php echo BASE_URL; ?>/assets/images/emblem.svg" alt="Emblem of Uttar Pradesh" class="emblem">
      <div class="dept-name">
        <span class="dept-en"><?php echo DEPT_NAME_EN; ?></span>
        <span class="dept-hi"><?php echo GOVT_NAME_HI; ?></span>
      </div>
    </div>
    <div class="header-tools">
      <div class="text-resize" role="group" aria-label="Text size controls">
        <button type="button" onclick="resizeText(1)" aria-label="Increase text size">A+</button>
        <button type="button" onclick="resizeText(0)" aria-label="Reset text size">A</button>
        <button type="button" onclick="resizeText(-1)" aria-label="Decrease text size">A-</button>
      </div>
      <button type="button" id="contrast-toggle" onclick="toggleContrast()" aria-pressed="false">
        High Contrast
      </button>
      <div class="lang-switch">
        <a href="?lang=en" hreflang="en" lang="en" <?php echo $lang === 'en' ? 'aria-current="true" class="active"' : ''; ?> onclick="return confirmLangSwitch(this)">English</a>
        <span aria-hidden="true">|</span>
        <a href="?lang=hi" hreflang="hi" lang="hi" <?php echo $lang === 'hi' ? 'aria-current="true" class="active"' : ''; ?> onclick="return confirmLangSwitch(this)">हिन्दी</a>
      </div>
    </div>
  </div>

  <nav class="main-nav" aria-label="Primary navigation">
    <ul>
      <li><a href="<?php echo BASE_URL; ?>/index.php"><?php echo t('nav_home'); ?></a></li>
      <li><a href="<?php echo BASE_URL; ?>/about.php"><?php echo t('nav_about'); ?></a></li>
      <li><a href="<?php echo BASE_URL; ?>/help.php"><?php echo t('nav_help'); ?></a></li>
      <li><a href="<?php echo BASE_URL; ?>/contact.php"><?php echo t('nav_contact'); ?></a></li>
      <li><a href="<?php echo BASE_URL; ?>/feedback.php"><?php echo t('nav_feedback'); ?></a></li>
      <li><a href="<?php echo BASE_URL; ?>/sitemap.php"><?php echo t('nav_sitemap'); ?></a></li>
      <li>
        <!-- Ref 5.1.12: prominent National Portal link, opens new window -->
        <a href="https://www.india.gov.in" target="_blank" rel="noopener noreferrer" onclick="return confirmExternal(this)">
          <?php echo t('nav_national'); ?> <span class="ext-icon" aria-hidden="true">↗</span>
          <span class="sr-only">(opens in new window, external site)</span>
        </a>
      </li>
    </ul>
  </nav>
</header>

<main id="main-content" tabindex="-1">
