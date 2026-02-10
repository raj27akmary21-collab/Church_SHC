<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard | SHC Shrine</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f1f5f9;
}

/* Title */
.header{
    padding:25px;
    text-align:center;
}
.header h2{
    color:#0b3d91;
    margin-bottom:5px;
}
.header p{
    color:#555;
}

/* Cards */
.dashboard{
    max-width:1100px;
    margin:20px auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    padding:20px;
}

.card{
    padding:25px;
    border-radius:16px;
    color:white;
    box-shadow:0 12px 30px rgba(0,0,0,0.2);
    transition:0.3s;
}
.card:hover{
    transform:translateY(-6px);
}

.card h3{
    margin-top:0;
    font-size:22px;
}
.card p{
    font-size:14px;
    opacity:0.9;
}

.card a{
    display:inline-block;
    margin-top:15px;
    padding:8px 18px;
    background:rgba(255,255,255,0.25);
    color:white;
    border-radius:20px;
    text-decoration:none;
    font-size:14px;
}

/* Colors */
.blue{background:linear-gradient(135deg,#1e3c72,#2a5298);}
.green{background:linear-gradient(135deg,#11998e,#38ef7d);}
.purple{background:linear-gradient(135deg,#6a11cb,#2575fc);}
.orange{background:linear-gradient(135deg,#f7971e,#ffd200);} 
.red{background:linear-gradient(135deg,#cb2d3e,#ef473a);}

/* Logout */
.logout{
    text-align:center;
    margin-bottom:30px;
}
.logout a{
    color:#b00020;
    font-weight:bold;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="header">
    <h2> Admin Dashboard</h2>
</div>

<div class="dashboard">

    <div class="card blue">
        <h3>Hostels</h3>
        <p>Manage hostel details and access.</p>
        <a href="hostels.php">Open</a>
    </div>

    <div class="card green">
        <h3>Attendance</h3>
        <p>View and manage daily attendance.</p>
        <a href="attendance.php">Manage</a>
    </div>

    <div class="card purple">
        <h3>Mass Intentions</h3>
        <p>Add and update Mass intentions.</p>
        <a href="mass_intentions.php">Open</a>
    </div>

    <div class="card orange">
        <h3>Liturgical Calendar</h3>
        <p>Edit liturgical events.</p>
        <a href="liturgical_calendar.php">Edit</a>
    </div>

    <div class="card red">
        <h3>Daily Bible Word</h3>
        <p>Update daily Bible verses.</p>
        <a href="daily_bible_word.php">Update</a>
    </div>

</div>

<div class="logout">
    <a href="logout.php">Logout</a>
</div>

</body>
</html>