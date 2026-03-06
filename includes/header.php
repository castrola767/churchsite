<?php
/**
 * includes/header.php — Shared nav for Community Fellowship Church Kanyariri
 */
$pageTitle = $pageTitle ?? 'Community Fellowship Church – Kanyariri';
$activeNav = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <meta name="description" content="Community Fellowship Church Kanyariri – Proclaiming the Full Gospel of Jesus Christ in Muthure along the Western By-Pass."/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <span class="mobile-close" id="mobileClose">✕</span>
  <a href="index.php"    <?php if($activeNav==='home')     echo 'class="active"';?>>Home</a>
  <a href="about.php"    <?php if($activeNav==='about')    echo 'class="active"';?>>About</a>
  <a href="sermons.php"  <?php if($activeNav==='sermons')  echo 'class="active"';?>>Sermons</a>
  <a href="salvation.php"<?php if($activeNav==='salvation')echo 'class="active"';?>>Salvation</a>
  <a href="events.php"   <?php if($activeNav==='events')   echo 'class="active"';?>>Events</a>
  <a href="give.php"     <?php if($activeNav==='give')     echo 'class="active"';?>>Give</a>
  <a href="contact.php"  <?php if($activeNav==='contact')  echo 'class="active"';?>>Contact</a>
</div>

<!-- NAV -->
<nav>
  <a href="index.php" class="logo">
    <div class="logo-icon">✝</div>
    <div class="logo-text">
      Community Fellowship
      <span>Church – Kanyariri</span>
    </div>
  </a>
  <ul class="nav-links">
    <li><a href="index.php"    <?php if($activeNav==='home')     echo 'class="active"';?>>Home</a></li>
    <li><a href="about.php"    <?php if($activeNav==='about')    echo 'class="active"';?>>About</a></li>
    <li><a href="sermons.php"  <?php if($activeNav==='sermons')  echo 'class="active"';?>>Sermons</a></li>
    <li><a href="salvation.php"<?php if($activeNav==='salvation')echo 'class="active"';?>>Salvation</a></li>
    <li><a href="events.php"   <?php if($activeNav==='events')   echo 'class="active"';?>>Events</a></li>
    <li><a href="give.php"     <?php if($activeNav==='give')     echo 'class="active"';?>>Give</a></li>
    <li><a href="contact.php"  <?php if($activeNav==='contact')  echo 'class="active"';?>>Contact</a></li>
  </ul>
  <a href="contact.php" class="nav-cta">Visit Us</a>
  <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
</nav>
