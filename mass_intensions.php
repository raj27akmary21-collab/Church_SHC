<?php
session_start();
include "db.php";

$mi_sql = "CREATE TABLE IF NOT EXISTS mass_intentions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intention_type ENUM(
        'Repose of the Soul (RIP)',
        'Special Intentions',
        'Thanksgiving',
        'Birthday / Marriage Anniversary',
        'Private Intentions'
    ) NOT NULL,
    name VARCHAR(150),
    reason TEXT NOT NULL,
    mass_date DATE NOT NULL,
    visible ENUM('yes','no') DEFAULT 'yes',
    approved TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $mi_sql)) {
    echo "Table created successfully or already exists.";
} else {
    // This will tell you EXACTLY what went wrong
    echo "Error creating table: " . mysqli_error($conn);
}