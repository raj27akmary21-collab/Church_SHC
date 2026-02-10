<?php
// Simple MySQL connection test for XAMPP
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'shc_church';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Connection failed: (' . mysqli_connect_errno() . ') ' . mysqli_connect_error());
}
echo 'Connected to MySQL successfully to database ' . htmlspecialchars($db) . '<br>';

// Show MySQL server info
echo 'Server info: ' . mysqli_get_host_info($conn) . '<br>';

// Show existing tables
$res = mysqli_query($conn, "SHOW TABLES");
if ($res) {
    echo 'Tables in ' . htmlspecialchars($db) . ':<br><ul>';
    while ($row = mysqli_fetch_row($res)) {
        echo '<li>' . htmlspecialchars($row[0]) . '</li>';
    }
    echo '</ul>';
} else {
    echo 'Unable to list tables: ' . mysqli_error($conn);
}

mysqli_close($conn);
?>