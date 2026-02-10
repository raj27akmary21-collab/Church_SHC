<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'shc_church';

// Connect to MySQL server (no DB specified) so we can create the DB if it does not exist
// If MySQL uses a non-default port, update $port accordingly (default 3306)
$port = 3306;
$conn = mysqli_connect($host, $user, $pass, '', $port);
if (!$conn) {
    die("Database connection failed to MySQL server at {$host}:{$port} using user '{$user}': (" . mysqli_connect_errno() . ") " . mysqli_connect_error() . ".\nStart MySQL in XAMPP and verify credentials/port.");
}

// Create database if it doesn't exist
$create_db_sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!mysqli_query($conn, $create_db_sql)) {
    die('Failed to create database: ' . mysqli_error($conn));
}

// Select the created/existing database
if (!mysqli_select_db($conn, $dbname)) {
    die('Failed to select database: ' . mysqli_error($conn));
}

// Use UTF-8
mysqli_set_charset($conn, 'utf8mb4');

// Create liturgical_calendar table if it doesn't exist
$table_sql = "
CREATE TABLE IF NOT EXISTS liturgical_calendar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_date DATE NOT NULL,
    event_title VARCHAR(255) NOT NULL,
    contents_included TEXT,
    hostel VARCHAR(50) DEFAULT 'general'
);
";
if (!mysqli_query($conn, $table_sql)) {
    die("Error creating table: " . mysqli_error($conn));
}

// If an older column 'description' exists (from previous versions), rename it to 'contents_included'
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM liturgical_calendar LIKE 'description'");
if ($col_check && mysqli_num_rows($col_check) > 0) {
    mysqli_query($conn, "ALTER TABLE liturgical_calendar CHANGE description contents_included TEXT");
} 

// Insert sample data if table is empty
$check_sql = "SELECT COUNT(*) as count FROM liturgical_calendar";
$result = mysqli_query($conn, $check_sql);
$row = mysqli_fetch_assoc($result);
if ($row['count'] == 0) {
    // Note: removed invalid date 2026-02-29 (2026 is not a leap year)
    $insert_sql = "
    INSERT INTO liturgical_calendar (event_date, event_title, contents_included, hostel) VALUES
    ('2026-01-01', 'Mary, the Holy Mother of God', 'Solemnity, Holy Day of Obligation', 'general'),
    ('2026-01-02', 'Saints Basil the Great and Gregory Nazianzen', 'Memorial', 'general'),
    ('2026-01-03', 'Most Holy Name of Jesus', 'Weekday/Christmas observance', 'general'),
    ('2026-01-04', '2nd Sunday after Christmas', 'Sunday, Ordinary Time I', 'general'),
    ('2026-01-06', 'Epiphany of the Lord', 'Solemnity', 'general'),
    ('2026-01-11', 'Baptism of the Lord', 'Feast', 'general'),
    ('2026-01-17', 'St. Anthony, Abbot', 'Memorial', 'general'),
    ('2026-01-18', '2nd Sunday in Ordinary Time', 'Sunday', 'general'),
    ('2026-01-25', '3rd Sunday in Ordinary Time', 'Sunday', 'general'),
    ('2026-01-28', 'St. Thomas Aquinas', 'Memorial', 'general'),

    ('2026-02-15', 'Transfiguration Sunday', 'Sunday', 'general'),
    ('2026-02-18', 'Ash Wednesday', 'Start of Lent', 'general'),
    ('2026-02-21', 'St. Peter Damian', 'Memorial/Commemoration', 'general'),
    ('2026-02-22', '1st Sunday of Lent', 'Sunday', 'general'),
    ('2026-02-23', 'Saint Polycarp', 'Memorial/Commemoration', 'general'),

    ('2026-03-01', '2nd Sunday of Lent', 'Sunday', 'general'),
    ('2026-03-08', '3rd Sunday of Lent', 'Sunday', 'general'),
    ('2026-03-15', '4th Sunday of Lent (Laetare)', 'Sunday', 'general'),
    ('2026-03-25', 'The Annunciation of the Lord', 'Solemnity', 'general'),
    ('2026-03-29', 'Palm Sunday', 'Sunday', 'general'),

    ('2026-04-02', 'Maundy Thursday', 'Holy Thursday (Lord\'s Supper)', 'general'),
    ('2026-04-03', 'Good Friday', 'Passion of the Lord', 'general'),
    ('2026-04-04', 'Holy Saturday', 'Easter Vigil', 'general'),
    ('2026-04-05', 'Easter Sunday', 'Solemnity', 'general'),
    ('2026-04-12', 'Divine Mercy Sunday', 'Sunday', 'general'),
    ('2026-04-19', '3rd Sunday of Easter', 'Sunday', 'general'),
    ('2026-04-25', 'St. Mark, Evangelist', 'Feast', 'general'),

    ('2026-05-14', 'Ascension of the Lord', 'Solemnity', 'general'),
    ('2026-05-24', 'Pentecost', 'Solemnity', 'general'),
    ('2026-05-31', 'Trinity Sunday', 'Solemnity', 'general'),

    ('2026-06-04', 'Corpus Christi', 'Solemnity', 'general'),
    ('2026-06-12', 'The Most Sacred Heart of Jesus', 'Solemnity', 'general'),
    ('2026-06-24', 'Nativity of St. John the Baptist', 'Solemnity', 'general'),

    ('2026-07-25', 'St. James, Apostle', 'Memorial', 'general'),

    ('2026-08-15', 'Assumption of the Blessed Virgin Mary', 'Solemnity, Holy Day of Obligation', 'general'),

    ('2026-09-08', 'Nativity of the Blessed Virgin Mary', 'Feast', 'general'),
    ('2026-09-14', 'Exaltation of the Holy Cross', 'Feast', 'general'),

    ('2026-10-02', 'Guardian Angels', 'Memorial', 'general'),
    ('2026-10-04', 'St. Francis of Assisi', 'Memorial', 'general'),

    ('2026-11-01', 'All Saints', 'Solemnity, Holy Day of Obligation', 'general'),
    ('2026-11-02', 'All Souls', 'Commemoration', 'general'),

    ('2026-12-08', 'Immaculate Conception', 'Solemnity, Holy Day of Obligation', 'general'),
    ('2026-12-25', 'Nativity of the Lord (Christmas)', 'Solemnity, Holy Day of Obligation', 'general'),
    ('2026-12-26', 'St. Stephen, the First Martyr', 'Feast', 'general');
    ";

    if (!mysqli_query($conn, $insert_sql)) {
        die('Error inserting liturgical calendar: ' . mysqli_error($conn));
    }
}

// Create mass_intentions table if it doesn't exist
$mi_sql = "
CREATE TABLE mass_intentions (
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

    mass_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved TINYINT(1) DEFAULT 1
);
";

// Insert sample mass intention if table empty
$check_mi = "SELECT COUNT(*) as cnt FROM mass_intentions";
$res_mi = mysqli_query($conn, $check_mi);
$row_mi = mysqli_fetch_assoc($res_mi);
if ($row_mi['cnt'] == 0) {
    $insert_mi = "INSERT INTO mass_intentions (name, intention_type, message, donor_email, mass_date) VALUES
    ('John Doe', 'Birthday', 'For blessings on my birthday', 'john@example.com', '2026-03-01'),
    ('Jane Smith', 'Anniversary', 'For a happy anniversary', 'jane@example.com', '2026-03-05');"
    ;
  
}

?>
