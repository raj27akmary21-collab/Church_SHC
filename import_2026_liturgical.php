<?php
// import_2026_liturgical.php
// Safe import: backup existing 2026 rows, delete them, and insert provided 2026 events

include __DIR__ . '/db.php'; // reuses existing DB connection ($conn)

$timestamp = date('Ymd_His');
$backup_table = "liturgical_calendar_backup_2026_{$timestamp}";

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Create backup table and copy existing 2026 rows
    $sql = "CREATE TABLE `$backup_table` LIKE liturgical_calendar";
    if (!mysqli_query($conn, $sql)) throw new Exception('Backup table creation failed: ' . mysqli_error($conn));

    $sql = "INSERT INTO `$backup_table` SELECT * FROM liturgical_calendar WHERE YEAR(event_date) = 2026";
    if (!mysqli_query($conn, $sql)) throw new Exception('Backing up existing rows failed: ' . mysqli_error($conn));

    // Delete existing 2026 rows
    $sql = "DELETE FROM liturgical_calendar WHERE YEAR(event_date) = 2026";
    if (!mysqli_query($conn, $sql)) throw new Exception('Deleting old 2026 rows failed: ' . mysqli_error($conn));

    // Insert provided 2026 events
    $insert_sql = "INSERT INTO liturgical_calendar (event_date, event_title, contents_included, hostel) VALUES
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
    ('2026-12-26', 'St. Stephen, the First Martyr', 'Feast', 'general');";

    if (!mysqli_query($conn, $insert_sql)) throw new Exception('Inserting new 2026 rows failed: ' . mysqli_error($conn));

    mysqli_commit($conn);

    $inserted = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM liturgical_calendar WHERE YEAR(event_date)=2026");
    $irow = mysqli_fetch_assoc($inserted);

    echo "<h2>Import complete</h2>\n";
    echo "<p>Backup table created: <strong>$backup_table</strong></p>\n";
    echo "<p>Inserted events for 2026: <strong>" . intval($irow['cnt']) . "</strong></p>\n";
    echo "<p><a href='liturgical_calendar.php'>View calendar</a></p>\n";

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo '<h2>Error</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>';
}

?>