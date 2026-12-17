<?php
require_once __DIR__ . '/../config.php';
$pageTitle = isset($pageTitle) ? $pageTitle : cp_t('CoralPost — رتّب محتواك بهدوء', 'CoralPost — Your content, in rhythm');
$pageDescription = isset($pageDescription) ? $pageDescription : cp_t('مساحة هادئة لتنظيم فيديوهاتك والاستعداد لنشرها.', 'A calm workspace to organize videos and prepare your publishing schedule.');
$activePage = isset($activePage) ? $activePage : '';
$lang = cp_lang();
?>
<!doctype html>
<html lang="<?= cp_e($lang) ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#151312">
  <meta name="description" content="<?= cp_e($pageDescription) ?>">
  <meta name="color-scheme" content="dark">
  <title><?= cp_e($pageTitle) ?></title>
  <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
  <link rel="apple-touch-icon" href="assets/images/coralpost-app-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=1.0.0">
</head>
<body>
<a class="skip-link" href="#main-content"><?= cp_t('تجاوز إلى المحتوى', 'Skip to content') ?></a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= cp_url('index.php') ?>" aria-label="CoralPost home">
      <img src="assets/images/logo-mark.svg" alt="" width="42" height="42">
      <span class="brand-word">Coral<span>Post</span><small><?= cp_t('رتّب وقتك، وخلّ الإبداع يمشي', 'Make room for creativity') ?></small></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?= cp_t('فتح القائمة', 'Open menu') ?>">
      <span></span><span></span><span></span>
    </button>
    <nav class="primary-nav" id="primary-nav" aria-label="<?= cp_t('التنقل الرئيسي', 'Primary navigation') ?>">
      <a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= cp_url('index.php') ?>"><?= cp_t('الرئيسية', 'Home') ?></a>
      <a class="nav-link" href="<?= cp_url('index.php', '#features') ?>"><?= cp_t('المميزات', 'Features') ?></a>
      <a class="nav-link" href="<?= cp_url('index.php', '#how-it-works') ?>"><?= cp_t('كيف يعمل', 'How it works') ?></a>
      <a class="nav-link <?= $activePage === 'support' ? 'active' : '' ?>" href="<?= cp_url('support.php') ?>"><?= cp_t('الدعم', 'Support') ?></a>
      <div class="nav-actions">
        <a class="language-switch" href="<?= cp_url(basename($_SERVER['PHP_SELF'])) ?>" aria-label="Switch language"><?= cp_is_ar() ? 'EN' : 'عربي' ?></a>
        <a class="button button-small button-primary" href="<?= cp_url('index.php', '#roadmap') ?>"><?= cp_t('اكتشف المشروع', 'Explore the project') ?><span class="button-arrow" aria-hidden="true">↗</span></a>
      </div>
    </nav>
  </div>
</header>
<main id="main-content">
