<?php
session_start();
include __DIR__ . '/db.php';

$hostel = isset($_GET['hostel']) ? ucfirst(strtolower($_GET['hostel'])) : '';
$hostels = ['Guezou', 'Rinaldi', 'Murphy', 'Amalgam'];

if (!in_array($hostel, $hostels)) {
    header('Location: hostels.php');
    exit;
}

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $hostel_name = $_POST['hostel'];

    $stmt = $conn->prepare(
        "SELECT id, username, password 
         FROM hostel_users 
         WHERE username = ? AND hostel = ?"
    );
    $stmt->bind_param("ss", $username, $hostel_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['hostel_user_id'] = $user['id'];
            $_SESSION['hostel_name'] = $hostel_name;
            $_SESSION['hostel_username'] = $username;

            header("Location: hostel_dashboard.php?hostel=" . strtolower($hostel_name));
            exit;
        } else {
            $error = "Invalid credentials for $hostel Hostel";
        }
    } else {
        $error = "Invalid credentials for $hostel Hostel";
    }

    $stmt->close();
}
?>
