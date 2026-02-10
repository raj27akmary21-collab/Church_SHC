<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sacred Heart College Shrine</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- TOP HEADER BAR -->
<div class="top-header">
    <!-- Logo Header -->
    <div class="logo-header">
    <img src="images/ChatGPT Image Jan 22, 2026, 10_05_14 PM.png" style="width: 150px; height:150px;">

</div>

    <!-- CENTER: Title -->
    <div class="top-center">
        <h1><span style="color: #ff0022;">SACRED HEART COLLEGE SHRINE</span></h1>
       <h2><p><span style="color: #00409a;">SACRED HEART COLLEGE (AUTONOMOUS)</span></p></h2>
        <p>(Affiliated to Thiruvalluvar University, Vellore)</p>
        <p>Accredited by NAAC (5th Cycle – under RAF) with CGPA of 3.53/4 at 'A++' Grade,80th College in India – NIRF 2024</p>
</div>

    <!-- RIGHT: Welcome User -->
    <div class="top-right">
        <?php if (isset($_SESSION['student_name'])) { ?>
            <span>Welcome <strong><?php echo $_SESSION['student_name']; ?></strong></span>
        <?php } else { ?>
              <img src="images/SHC IMG 2.jpeg" style="width: 150px; height:150px;">
        <?php } ?>
    </div>
</div>

<!-- NAVIGATION BAR -->
<nav class="main-nav">
    <a href="about.php">About</a>
    <a href="hostels.php">Hostels</a>
    <a href="admin.php">Admin</a>
    <a href="mass_intentions.php">Mass Intentions</a>
    <a href="liturgical_calendar.php">Liturgical Calendar</a>
    <a href="daily_bible_word.php">Daily Bible Word</a>
</nav>
