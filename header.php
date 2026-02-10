<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SACRED HEART SHRINE</title>
    <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
<header>
    <div class="navbar">
        <h1>SACRED HEART SHRINE</h1>
        <nav>
            <a href="about.php">About</a>
            <a href="#hostels">Hostels</a>
            <a href="mass_intentions.php">Mass Intentions</a>
            <a href="liturgical_calendar.php">Liturgical Calendar</a>
            <a href="daily_bible_word.php">Daily Bible Word</a>
            <a href="admin.php">Admin</a>
        </nav>
    </div>
</header>
