
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>  SHC Admin Login | SHC Shrine</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#0b3d91,#2ca045);
}

.login-wrapper{
    width:360px;
    background:#fff;
    padding:35px;
    border-radius:16px;
    box-shadow:0 20px 45px rgba(0,0,0,0.25);
    text-align:center;
}

.login-wrapper h2{
    color:#0b3d91;
    margin-bottom:5px;
}

.login-wrapper p{
    color:#666;
    font-size:14px;
    margin-bottom:20px;
}

.input-group{
    text-align:left;
    margin-bottom:15px;
}

.input-group label{
    font-weight:600;
    font-size:14px;
    color:#333;
}

.input-group input{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    margin-top:5px;
    font-size:14px;
}

.input-group input:focus{
    outline:none;
    border-color:#2ca045;
    box-shadow:0 0 5px rgba(44,160,69,0.4);
}

.login-btn{
    width:100%;
    padding:12px;
    background:linear-gradient(135deg,#0b3d91,#2ca045);
    border:none;
    border-radius:25px;
    color:white;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
}

.login-btn:hover{
    opacity:0.9;
}

.error{
    background:#ffe5e5;
    color:#c62828;
    padding:8px;
    border-radius:8px;
    margin-bottom:10px;
    font-size:13px;
}

.footer-text{
    margin-top:18px;
    font-size:12px;
    color:#888;
}
</style>
</head>

<body>

<div class="login-wrapper">
    <h2>Admin Login</h2>
    <p>Sacred Heart College Shrine</p>

    <?php if(isset($_GET['error'])){ ?>
        <div class="error">Invalid Username or Password</div>
    <?php } ?>

    <form method="POST" action="admin_check.php">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button class="login-btn" name="login">Login</button>
    </form>

    <div class="footer-text">
        © 2026 Sacred Heart College Shrine
    </div>
</div>

</body>
</html>
