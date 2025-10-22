<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Golden Fork | Fine Dining Redefined</title>
 <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">
  <a href="index.php" class="logo">
    <img src="assets/images/logo.png" alt="The Golden Fork Logo" class="logo-img">
    <span class="logo-text">The Golden Fork</span>
  </a>
  <nav>
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<ul>
  <li><a href="index.php" class="<?= ($currentPage == 'index.php') ? 'active' : '' ?>">Home</a></li>
  <li><a href="about.php" class="<?= ($currentPage == 'about.php') ? 'active' : '' ?>">About</a></li>
  <li><a href="menu.php" class="<?= ($currentPage == 'menu.php') ? 'active' : '' ?>">Menu</a></li>
  <li><a href="contact.php" class="<?= ($currentPage == 'contact.php') ? 'active' : '' ?>">Contact</a></li>
</ul>
    </ul>
  </nav>
</header>

