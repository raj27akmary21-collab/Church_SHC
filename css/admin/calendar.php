<?php
session_start();
include __DIR__ . '/../db.php';

/* ADMIN PROTECTION */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

/* DELETE EVENT */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM liturgical_calendar WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: liturgical_calendar.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin – Liturgical Calendar</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;600;800&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Outfit',sans-serif;
            background:#0f172a;
            color:white;
            margin:0;
        }
        .container{
            max-width:1100px;
            margin:auto;
            padding:40px;
        }
        h1{
            font-size:2.5rem;
            margin-bottom:20px;
        }
        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }
        .btn{
            padding:12px 20px;
            border-radius:10px;
            font-weight:700;
            text-decoration:none;
            color:white;
        }
        .btn-add{ background:#22c55e; }
        .btn-back{ background:#334155; }

        table{
            width:100%;
            border-collapse:collapse;
            background:#020617;
            border-radius:14px;
            overflow:hidden;
        }
        th,td{
            padding:15px;
            border-bottom:1px solid #1e293b;
            text-align:left;
        }
        th{
            background:#020617;
            color:#94a3b8;
            text-transform:uppercase;
            font-size:0.8rem;
        }
        tr:hover{ background:#020617; }

        .tag{
            padding:5px 10px;
            border-radius:20px;
            font-size:0.7rem;
            font-weight:700;
        }
        .green{background:#22c55e;}
        .red{background:#ef4444;}
        .violet{background:#8b5cf6;}
        .white{background:#e5e7eb;color:#020617;}

        .action a{
            margin-right:10px;
            text-decoration:none;
            font-weight:700;
        }
        .edit{color:#38bdf8;}
        .delete{color:#ef4444;}
    </style>
</head>

<body>
<div class="container">

    <div class="top-bar">
        <h1> Admin – Liturgical Calendar</h1>
        <div>
            <a href="add_event.php" class="btn btn-add">➕ Add Event</a>
            <a href="dashboard.php" class="btn btn-back">⬅ Dashboard</a>
        </div>
    </div>

    <table>
        <tr>
            <th>Date</th>
            <th>Title</th>
            <th>Description</th>
            <th>Season</th>
            <th>Action</th>
        </tr>

        <?php
        $res = $conn->query("SELECT * FROM liturgical_calendar ORDER BY event_date");
        while($row = $res->fetch_assoc()):
        ?>
        <tr>
            <td><?= date("d M Y", strtotime($row['event_date'])) ?></td>
            <td><?= htmlspecialchars($row['event_title']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td><span class="tag <?= $row['color'] ?>"><?= strtoupper($row['color']) ?></span></td>
            <td class="action">
                <a href="edit_event.php?id=<?= $row['id'] ?>" class="edit">✏ Edit</a>
                <a href="?delete=<?= $row['id'] ?>" class="delete"
                   onclick="return confirm('Delete this event?')">🗑 Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>
</body>
</html>
