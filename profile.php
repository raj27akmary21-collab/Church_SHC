<?php
require_once 'includes/header.php';
require_once 'db.php';
session_start();
?>

<div class="hero">User Profile</div>

<div class="section">
    <h2>Your Profile</h2>
    <?php
    if (isset($_SESSION['user_id'])) {
        $uid = (int) $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT fullname, email, photo FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $uid);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows) {
            $row = $res->fetch_assoc();
            $name = htmlspecialchars($row['fullname']);
            $email = htmlspecialchars($row['email']);
            echo "<p>Name: $name</p><p>Email: $email</p>";
            if (!empty($row['photo'])) {
                $photoSrc = htmlspecialchars($row['photo']);
                $filePath = __DIR__ . '/' . $row['photo'];
                if (file_exists($filePath)) {
                    echo "<p><img src='" . $photoSrc . "' alt='Profile Photo' style='max-width:150px;border-radius:8px;'></p>";
                }
            }
        } else {
            echo "<p>User not found.</p>";
        }
    } else {
        echo "<p>Please <a href='login.php'>login</a> to view your profile.</p>";
    }
    ?>
</div>

<?php
require_once 'includes/footer.php';
?>