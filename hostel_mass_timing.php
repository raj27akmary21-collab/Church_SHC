<?php
include __DIR__ . '/db.php';
include __DIR__ . '/includes/header.php';

// Handle adding/updating mass timing
if (isset($_POST['submit'])) {
    $hostel = $_POST['hostel'];
    $day = $_POST['day'];
    $mass_time = $_POST['mass_time'];
    $priest_name = $_POST['priest_name'];

    // Check if timing exists
    $stmt = $conn->prepare("SELECT id FROM hostel_mass_timing WHERE hostel = ? AND day = ?");
    $stmt->bind_param("ss", $hostel, $day);
    $stmt->execute();
    $check = $stmt->get_result();
    $stmt->close();

    if ($check->num_rows > 0) {
        // Update
        $stmt = $conn->prepare(
            "UPDATE hostel_mass_timing SET mass_time = ?, priest_name = ? WHERE hostel = ? AND day = ?"
        );
        $stmt->bind_param("ssss", $mass_time, $priest_name, $hostel, $day);
    } else {
        // Insert
        $stmt = $conn->prepare(
            "INSERT INTO hostel_mass_timing (hostel, day, mass_time, priest_name) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $hostel, $day, $mass_time, $priest_name);
    }
    
    $stmt->execute();
    $stmt->close();
    $success = "Mass timing saved successfully!";
}

// Fetch mass timings
$stmt = $conn->prepare("SELECT * FROM hostel_mass_timing ORDER BY hostel, day");
$stmt->execute();
$timings_result = $stmt->get_result();
$stmt->close();

$hostels = ['Guezou', 'Rinaldi', 'Murphy', 'Amalgam'];
$days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
?>

<div class="section">
    <h2>Mass Timings</h2>
    <p>Manage mass schedules for each hostel</p>

    <?php if (isset($success)): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Add/Update Mass Timing Form -->
    <div class="mass-timing-form">
        <h3>Set Mass Timing</h3>
        <form method="post" class="form">
            <label for="hostel">Hostel:</label>
            <select id="hostel" name="hostel" required>
                <option value="">-- Select Hostel --</option>
                <?php foreach ($hostels as $h): ?>
                    <option value="<?php echo $h; ?>"><?php echo $h; ?> Hostel</option>
                <?php endforeach; ?>
            </select>

            <label for="day">Day of Week:</label>
            <select id="day" name="day" required>
                <option value="">-- Select Day --</option>
                <?php foreach ($days as $d): ?>
                    <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="mass_time">Mass Time:</label>
            <input type="time" id="mass_time" name="mass_time" required>

            <label for="priest_name">Priest Name:</label>
            <input type="text" id="priest_name" name="priest_name" placeholder="Enter priest name" required>

            <button type="submit" name="submit" class="btn-primary">Save Timing</button>
        </form>
    </div>

    <!-- Display Mass Timings by Hostel -->
    <div style="margin-top: 40px;">
        <h3>Mass Schedule Overview</h3>
        
        <?php foreach ($hostels as $hostel): ?>
            <div class="hostel-timing-section">
                <h4><?php echo $hostel; ?> Hostel</h4>
                <table class="timing-table">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Priest</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->prepare(
                            "SELECT * FROM hostel_mass_timing WHERE hostel = ? ORDER BY FIELD(day, 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday')"
                        );
                        $stmt->bind_param("s", $hostel);
                        $stmt->execute();
                        $hostel_timings = $stmt->get_result();
                        $stmt->close();

                        if ($hostel_timings && $hostel_timings->num_rows > 0) {
                            while ($timing = $hostel_timings->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>{$timing['day']}</td>";
                                echo "<td>{$timing['mass_time']}</td>";
                                echo "<td>{$timing['priest_name']}</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' style='text-align: center;'>No mass timings set</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>

    <p style="text-align: center; margin-top: 20px;">
        <a href="hostels.php">Back to Hostels</a>
    </p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
