<?php
// app/views/layout/header.php
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Vehicle Rental</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <div class="brand">Vehicle Rental</div>
    <nav class="nav">
      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="index.php?url=home/index">Home</a>
        <a href="index.php?url=vehicle/index">Vehicles</a>
        <a class="btn btn-ghost" href="index.php?url=auth/logout">Logout</a>
      <?php else: ?>
        <a href="index.php?url=auth/login">Login</a>
        <a href="index.php?url=auth/register">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
