<?php include __DIR__ . '/includes/header.php'; ?>
<div id="about" class="section">
    <h2>About Church</h2>
    <p>This is a sample description about the church. You can update it based on your parish details.</p>
</div>

<div id="priest" class="section">
    <h3>Parish Priest</h3>
    <div class="cards">
        <div class="card">
            <img src="assets/priest.jpg" alt="Parish Priest" width="100" height="100" style="border-radius: 50%;" />
            <h3><?php echo "Fr. praveen peter"; ?></h3>
            <p>Parish Priest</p>
        </div>
    </div>
</div>
<div id="student" class="section">
    <h2>Our Church students</h2>
    <p>Meet the wonderful families that make up our church community.</p>
    <div class="cards">
        <div class="card">
            <img src="assets/guezou.jpg" alt=" guezou Photo" width="100" height="100" style="border-radius: 50%; margin-bottom: 10px;" />
            <h3>guezou Hostel Students</h3><p> Mass Details...</p>
        </div>
        <div class="card">
            <img src="assets/rinaldi.jpg" alt="rinadi Photo" width="100" height="100" style="border-radius: 50%; margin-bottom: 10px;" />
            <h3>Rinaldi Hostel Students</h3><p> Mass Details...</p>
        </div>
        <div class="card">
            <img src="assets/murphy.jpg" alt="murphy  Photo" width="100" height="100" style="border-radius: 50%; margin-bottom: 10px;" />
            <h3>Murphy Hostel Students </h3><p>Mass Details...</p>
        </div>
        <div class="card">
            <img src="assets/amalagam.jpg" alt="amalagam Photo" width="100" height="100" style="border-radius: 50%; margin-bottom: 10px;" />
            <h3>Amalagam Hostel Students </h3><p> Mass Details...</p>
        </div>
    </div>
</div>

<div id="admin" class="section">
    <h2>Admin Panel</h2>
    <p>Admin options: Login, Manage Members, Donations, Attendance, etc.</p>
</div>

<div id="profile" class="section">
    <h2>User Profile</h2>

    <?php 
    // example dynamic data
    $name = "Sample User";
    $email = "user@example.com";
    ?>

    <p>Name: <?php echo $name; ?></p>
    <p>Email: <?php echo $email; ?></p>
</div>

<div id="register" class="section">
    <h2>Register</h2>

    <form method="POST" action="save_register.php" enctype="multipart/form-data">
        <input type="text" name="fullname" placeholder="Full Name" required /><br><br>
        <input type="email" name="email" placeholder="Email" required /><br><br>
        <input type="password" name="password" placeholder="Password" required /><br><br>
        <label for="photo">Profile Photo (optional):</label><br>
        <input type="file" name="photo" id="photo" accept="image/*" /><br><br>
        <button type="submit">Register</button>
    </form>
</div>

<div id="contact" class="section">
    <h2>Help & Contact</h2>
    <p>📞 Phone: +91 98765 43210</p>
    <p>📧 Email: shc@example.com</p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
