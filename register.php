<?php
require_once 'includes/header.php';
?>

<div class="hero">Register</div>

<div class="section">
    <h2>Create Account</h2>
    <form method="POST" action="save_register.php" enctype="multipart/form-data">
        <input type="text" name="fullname" placeholder="Full Name" required /><br><br>
        <input type="email" name="email" placeholder="Email" required /><br><br>
        <input type="password" name="password" placeholder="Password" required /><br><br>
        <label for="photo">Profile Photo (optional):</label><br>
        <input type="file" name="photo" id="photo" accept="image/*" /><br><br>
        <button type="submit">Register</button>
    </form>
</div>

<?php
require_once 'includes/footer.php';
?>