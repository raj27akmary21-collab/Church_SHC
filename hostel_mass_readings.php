<?php
include __DIR__ . '/db.php';
include __DIR__ . '/includes/header.php';

// Get current month/year
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');
$month = isset($_GET['month']) ? $_GET['month'] : date('m');

// Handle adding new mass reading
if (isset($_POST['submit'])) {
    $date = $_POST['mass_date'];
    $first_reading = $_POST['first_reading'];
    $psalm = $_POST['psalm'];
    $second_reading = $_POST['second_reading'];
    $gospel = $_POST['gospel'];
    $hostel = isset($_POST['hostel']) ? $_POST['hostel'] : '';

    $stmt = $conn->prepare(
        "INSERT INTO hostel_mass_readings (date, first_reading, psalm, second_reading, gospel, hostel) 
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssss", $date, $first_reading, $psalm, $second_reading, $gospel, $hostel);
    $stmt->execute();
    $stmt->close();
    $success = "Mass reading added successfully!";
}

// Fetch mass readings for the selected month
$date_from = "$year-$month-01";
$date_to = date('Y-m-t', strtotime($date_from));

$stmt = $conn->prepare(
    "SELECT * FROM hostel_mass_readings 
     WHERE date BETWEEN ? AND ? 
     ORDER BY date ASC"
);
$stmt->bind_param("ss", $date_from, $date_to);
$stmt->execute();
$readings_result = $stmt->get_result();
$stmt->close();

$hostels = ['Guezou', 'Rinaldi', 'Murphy', 'Amalgam'];
?>

<div class="section">
    <h2>Daily Mass Readings</h2>
    <p>Monthly mass readings for all hostels</p>

    <?php if (isset($success)): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Add New Reading Form -->
    <div class="mass-form">
        <h3>Add Mass Reading</h3>
        <form method="post" class="form">
            <label for="mass_date">Date:</label>
            <input type="date" id="mass_date" name="mass_date" required>

            <label for="hostel">Hostel:</label>
            <select id="hostel" name="hostel" required>
                <option value="">-- Select Hostel --</option>
                <?php foreach ($hostels as $h): ?>
                    <option value="<?php echo $h; ?>"><?php echo $h; ?> Hostel</option>
                <?php endforeach; ?>
            </select>

            <label for="first_reading">First Reading:</label>
            <textarea id="first_reading" name="first_reading" placeholder="e.g., Genesis 1:1-5" rows="2" required></textarea>

            <label for="psalm">Psalm:</label>
            <textarea id="psalm" name="psalm" placeholder="e.g., Psalm 23" rows="2" required></textarea>

            <label for="second_reading">Second Reading:</label>
            <textarea id="second_reading" name="second_reading" placeholder="e.g., Romans 3:21-25" rows="2" required></textarea>

            <label for="gospel">Gospel:</label>
            <textarea id="gospel" name="gospel" placeholder="e.g., John 1:1-18" rows="2" required></textarea>

            <button type="submit" name="submit" class="btn-primary">Add Reading</button>
        </form>
    </div>

    <!-- Month Selector -->
    <div style="margin: 20px 0;">
        <form method="get" style="display: inline;">
            <label for="month">Select Month:</label>
            <input type="month" id="month" name="month" value="<?php echo $year . '-' . $month; ?>" onchange="this.form.submit()">
        </form>
    </div>

    <!-- Display Readings -->
    <div style="margin-top: 30px;">
        <h3>Readings for <?php echo date('F Y', strtotime($date_from)); ?></h3>
        <?php
        if ($readings_result && $readings_result->num_rows > 0) {
            while ($reading = $readings_result->fetch_assoc()) {
                echo "<div class='mass-reading-card'>";
                echo "<h4>" . date('d F Y (l)', strtotime($reading['date'])) . " - " . $reading['hostel'] . " Hostel</h4>";
                echo "<p><strong>First Reading:</strong> " . nl2br(htmlspecialchars($reading['first_reading'])) . "</p>";
                echo "<p><strong>Psalm:</strong> " . nl2br(htmlspecialchars($reading['psalm'])) . "</p>";
                echo "<p><strong>Second Reading:</strong> " . nl2br(htmlspecialchars($reading['second_reading'])) . "</p>";
                echo "<p><strong>Gospel:</strong> " . nl2br(htmlspecialchars($reading['gospel'])) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No mass readings for this month.</p>";
        }
        ?>
    </div>

    <p style="text-align: center; margin-top: 20px;">
        <a href="hostels.php">Back to Hostels</a>
    </p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
