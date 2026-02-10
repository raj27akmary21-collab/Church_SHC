<?php
session_start();
include __DIR__ . '/db.php';

$error = '';
$success = '';

if (isset($_POST['submit'])) {
    $regno = $_POST['regno'];
    $hostel = $_POST['hostel'];

    if (empty($regno) || empty($hostel)) {
        $error = "Please fill in all fields";
    } else {
        // Check if student exists
        $stmt = $conn->prepare("SELECT id, name, hostel FROM hostel_students WHERE registration_no = ? AND hostel = ?");
        $stmt->bind_param("ss", $regno, $hostel);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        if ($result && $result->num_rows > 0) {
            $student = $result->fetch_assoc();
            $_SESSION['hostel_student_id'] = $student['id'];
            $_SESSION['hostel_student_name'] = $student['name'];
            $_SESSION['hostel_name'] = $student['hostel'];
            $_SESSION['registration_no'] = $regno;
            
            header("Location: hostel_dashboard.php?hostel=" . strtolower(str_replace(' ', '', $hostel)));
            exit;
        } else {
            $error = "Invalid Registration Number or Hostel. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hostel Login - Sacred Heart Church</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 360px;
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            border-top: 5px solid #1e73be;
        }

        .login-box h2 {
            color: #1e73be;
            margin-bottom: 10px;
            font-size: 24px;
            text-align: center;
        }

        .login-box p {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: #1e73be;
            box-shadow: 0 0 5px rgba(30, 115, 190, 0.3);
        }

        button {
            width: 100%;
            background: #1e73be;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: #0d4a8f;
        }

        .error-message {
            background: #ffebee;
            color: #b71c1c;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #f44336;
        }

        .success-message {
            background: #e8f5e9;
            color: #1b5e20;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #4caf50;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }

        .login-footer a {
            color: #1e73be;
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .hostel-icon {
            text-align: center;
            font-size: 40px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="hostel-icon">🏨</div>
    <h2>Hostel Login</h2>
    <p>Sacred Heart Church Hostels</p>

    <?php if ($error): ?>
        <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="regno">Registration Number:</label>
            <input type="text" id="regno" name="regno" placeholder="Enter your registration number" required autofocus>
        </div>

        <div class="form-group">
            <label for="hostel">Select Hostel:</label>
            <select id="hostel" name="hostel" required>
                <option value="">-- Choose Your Hostel --</option>
                <option value="Guezou Hostel">Guezou Hostel</option>
                <option value="Rinaldi Hostel">Rinaldi Hostel</option>
                <option value="Murphy Hostel">Murphy Hostel</option>
                <option value="Amalgam Hostel">Amalgam Hostel</option>
            </select>
        </div>

        <button type="submit" name="submit">Login</button>
    </form>

    <div class="login-footer">
        <p>Contact hostel admin for credentials<br>
        <a href="hostels.php">← Back to Hostels</a></p>
    </div>
</div>

</body>
</html>
