<?php
include __DIR__ . '/db.php';
include __DIR__ . '/includes/header.php';

$hostel = isset($_GET['hostel']) ? ucfirst(strtolower($_GET['hostel'])) : '';
$hostels = ['Guezou', 'Rinaldi', 'Murphy', 'Amalgam'];

if (!in_array($hostel, $hostels)) {
    header('Location: hostels.php');
    exit;
}

// Handle attendance submission
if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];
    $reason = isset($_POST['reason']) ? $_POST['reason'] : '';

    $stmt = $conn->prepare(
        "INSERT INTO hostel_attendance (student_id, hostel, date, status, absent_reason) 
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $student_id, $hostel, $date, $status, $reason);
    $stmt->execute();
    $stmt->close();
    $success = "Attendance recorded successfully!";
}

// Fetch students for this hostel
$stmt = $conn->prepare("SELECT id, name, registration_no FROM hostel_students WHERE hostel = ?");
$stmt->bind_param("s", $hostel);
$stmt->execute();
$students_result = $stmt->get_result();
$stmt->close();

// Get attendance records
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$stmt = $conn->prepare(
    "SELECT * FROM hostel_attendance WHERE hostel = ? AND DATE_FORMAT(date, '%Y-%m') = ? ORDER BY date DESC"
);
$stmt->bind_param("ss", $hostel, $month);
$stmt->execute();
$attendance_result = $stmt->get_result();
$stmt->close();
?>

<div class="section">
    <h2><?php echo $hostel; ?> Hostel - Attendance</h2>

    <?php if (isset($success)): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Mark Attendance Form -->
    <div class="attendance-form">
        <h3>Mark Attendance</h3>
        <form method="post" class="form">
            <label for="student_id">Student:</label>
            <select id="student_id" name="student_id" required>
                <option value="">-- Select Student --</option>
                <?php
                if ($students_result && $students_result->num_rows > 0) {
                    while ($student = $students_result->fetch_assoc()) {
                        echo "<option value='{$student['id']}'>{$student['name']} ({$student['registration_no']})</option>";
                    }
                }
                ?>
            </select>

            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="">-- Select Status --</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select>

            <label for="reason">Absent Reason (if absent):</label>
            <textarea id="reason" name="reason" placeholder="Enter reason for absence" rows="3"></textarea>

            <button type="submit" name="submit" class="btn-primary">Mark Attendance</button>
        </form>
    </div>

    <!-- Month Filter -->
    <div style="margin: 20px 0;">
        <form method="get" style="display: inline;">
            <input type="hidden" name="hostel" value="<?php echo strtolower($hostel); ?>">
            <label for="month">Select Month:</label>
            <input type="month" id="month" name="month" value="<?php echo $month; ?>" onchange="this.form.submit()">
        </form>
    </div>

    <!-- Attendance Records -->
    <div style="margin-top: 30px;">
        <h3>Attendance Records - <?php echo $month; ?></h3>
        <table class="attendance-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student Name</th>
                    <th>Registration No</th>
                    <th>Status</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($attendance_result && $attendance_result->num_rows > 0) {
                    while ($record = $attendance_result->fetch_assoc()) {
                        $status_class = $record['status'] === 'Present' ? 'present' : 'absent';
                        echo "<tr class='{$status_class}'>";
                        echo "<td>" . date('d M Y', strtotime($record['date'])) . "</td>";
                        echo "<td>{$record['student_name']}</td>";
                        echo "<td>{$record['registration_no']}</td>";
                        echo "<td><strong>{$record['status']}</strong></td>";
                        echo "<td>{$record['absent_reason']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center;'>No attendance records for this month</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <p style="text-align: center; margin-top: 20px;">
        <a href="hostels.php">Back to Hostels</a>
    </p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
