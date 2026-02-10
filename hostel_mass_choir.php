<?php
include __DIR__ . '/db.php';
include __DIR__ . '/includes/header.php';

// Handle adding choir member
if (isset($_POST['add_member'])) {
    $hostel = $_POST['hostel'];
    $member_name = $_POST['member_name'];
    $voice_type = $_POST['voice_type'];
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';

    $stmt = $conn->prepare(
        "INSERT INTO hostel_mass_choir (hostel, name, voice_type, phone) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $hostel, $member_name, $voice_type, $phone);
    $stmt->execute();
    $stmt->close();
    $success = "Choir member added successfully!";
}

// Handle deleting choir member
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM hostel_mass_choir WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $success = "Choir member removed successfully!";
}

// Fetch all choir members
$stmt = $conn->prepare("SELECT * FROM hostel_mass_choir ORDER BY hostel, name");
$stmt->execute();
$choir_result = $stmt->get_result();
$stmt->close();

$hostels = ['Guezou', 'Rinaldi', 'Murphy', 'Amalgam'];
$voice_types = ['Soprano', 'Alto', 'Tenor', 'Bass'];
?>

<div class="section">
    <h2>Mass Choir Management</h2>
    <p>Manage choir members for each hostel</p>

    <?php if (isset($success)): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Add Choir Member Form -->
    <div class="choir-form">
        <h3>Add Choir Member</h3>
        <form method="post" class="form">
            <label for="hostel">Hostel:</label>
            <select id="hostel" name="hostel" required>
                <option value="">-- Select Hostel --</option>
                <?php foreach ($hostels as $h): ?>
                    <option value="<?php echo $h; ?>"><?php echo $h; ?> Hostel</option>
                <?php endforeach; ?>
            </select>

            <label for="member_name">Member Name:</label>
            <input type="text" id="member_name" name="member_name" placeholder="Enter choir member name" required>

            <label for="voice_type">Voice Type:</label>
            <select id="voice_type" name="voice_type" required>
                <option value="">-- Select Voice Type --</option>
                <?php foreach ($voice_types as $v): ?>
                    <option value="<?php echo $v; ?>"><?php echo $v; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" placeholder="Enter phone number">

            <button type="submit" name="add_member" class="btn-primary">Add Member</button>
        </form>
    </div>

    <!-- Display Choir Members by Hostel -->
    <div style="margin-top: 40px;">
        <h3>Choir Members</h3>
        
        <?php foreach ($hostels as $hostel): ?>
            <div class="hostel-choir-section">
                <h4><?php echo $hostel; ?> Hostel Choir</h4>
                <table class="choir-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Voice Type</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM hostel_mass_choir WHERE hostel = ? ORDER BY name");
                        $stmt->bind_param("s", $hostel);
                        $stmt->execute();
                        $hostel_choir = $stmt->get_result();
                        $stmt->close();

                        if ($hostel_choir && $hostel_choir->num_rows > 0) {
                            while ($member = $hostel_choir->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>{$member['name']}</td>";
                                echo "<td>{$member['voice_type']}</td>";
                                echo "<td>{$member['phone']}</td>";
                                echo "<td><a href='?delete={$member['id']}' class='btn-delete' onclick=\"return confirm('Delete this member?')\">Delete</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align: center;'>No choir members added</td></tr>";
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
