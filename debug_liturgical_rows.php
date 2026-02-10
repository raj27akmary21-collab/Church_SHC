<?php
include __DIR__ . '/db.php';

echo "<h2>Liturgical Calendar Debug</h2>";

// Count total rows
$res = mysqli_query($conn, "SELECT COUNT(*) as total FROM liturgical_calendar");
$row = mysqli_fetch_assoc($res);
echo "<p>Total rows: <strong>" . intval($row['total']) . "</strong></p>";

// Count 2026 rows
$res = mysqli_query($conn, "SELECT COUNT(*) as total2026 FROM liturgical_calendar WHERE YEAR(event_date)=2026");
$row = mysqli_fetch_assoc($res);
echo "<p>Rows for 2026: <strong>" . intval($row['total2026']) . "</strong></p>";

// Count per hostel
$res = mysqli_query($conn, "SELECT hostel, COUNT(*) as cnt FROM liturgical_calendar GROUP BY hostel ORDER BY cnt DESC");
if ($res) {
    echo "<h3>Counts by hostel</h3><ul>";
    while ($r = mysqli_fetch_assoc($res)) {
        echo "<li>" . htmlspecialchars($r['hostel']) . ": " . intval($r['cnt']) . "</li>";
    }
    echo "</ul>";
}

// Show all 2026 rows
$res = mysqli_query($conn, "SELECT event_date, event_title, contents_included, hostel FROM liturgical_calendar WHERE YEAR(event_date)=2026 ORDER BY event_date");
if ($res) {
    echo "<h3>2026 events</h3><table border=1 cellpadding=6><tr><th>Date</th><th>Title</th><th>Contents</th><th>Hostel</th></tr>";
    while ($r = mysqli_fetch_assoc($res)) {
        echo "<tr><td>" . htmlspecialchars($r['event_date']) . "</td><td>" . htmlspecialchars($r['event_title']) . "</td><td>" . htmlspecialchars($r['contents_included']) . "</td><td>" . htmlspecialchars($r['hostel']) . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>Unable to query 2026 rows: " . mysqli_error($conn) . "</p>";
}

?>