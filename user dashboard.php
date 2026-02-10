<?php
session_start();
include __DIR__ . '/db.php';

/*  PROTECT DASHBOARD */
if (!isset($_SESSION['hostel_user_id'])) {
    header("Location: hostels.php");
    exit;
}

/*  Validate hostel from URL */
$hostel = isset($_GET['hostel']) ? ucfirst(strtolower($_GET['hostel'])) : '';
$allowed_hostels = ['Guezou', 'Rinaldi', 'Murphy', 'Amalgam'];

if (!in_array($hostel, $allowed_hostels) || $hostel !== $_SESSION['hostel_name']) {
    header("Location: hostels.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $hostel; ?> Hostel Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="section">
    <h2><?php echo $hostel; ?> Hostel Dashboard</h2>

    <p>
        Welcome, <strong><?php echo htmlspecialchars($_SESSION['hostel_username']); ?></strong>
    </p>

    <div class="dashboard-cards">

        <!--  Mass Readings -->
        <div class="card">
            <h3>📖 Daily Mass Readings</h3>
            <p>View approved daily Mass readings.</p>
            <a href="hostel_mass_readings.php?hostel=<?php echo strtolower($hostel); ?>" class="btn-primary">
                View Readings
            </a>
        </div>

        <!-- 🙏 Mass Intentions -->
        <div class="card">
            <h3> Mass Intentions</h3>
            <p>View approved Mass intentions.</p>
            <a href="hostel_mass_intentions.php?hostel=<?php echo strtolower($hostel); ?>" class="btn-primary">
                View Intentions
            </a>
        </div>

        <!--  Logout -->
        <div class="card logout-card">
            <h3> Logout</h3>
            <p>End your session securely.</p>
            <a href="logout.php" class="btn-danger"
               onclick="return confirm('Are you sure you want to logout?')">
                Logout
            </a>
        </div>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
