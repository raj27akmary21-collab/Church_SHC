<?php
include __DIR__ . '/includes/header.php';

if(isset($_POST['login'])){
  $role = $_POST['role'];
  $user = $_POST['username'];
  $pass = $_POST['password'];

  if($role=="admin"){
    $sql = "SELECT * FROM admins WHERE username='$user' AND password='$pass'";
    $res = mysqli_query($conn,$sql);
    if(mysqli_num_rows($res)==1){
      $_SESSION['admin']=$user;
      header("Location: admin_dashboard.php");
    }
  }

  if($role=="student"){
    $sql = "SELECT * FROM students WHERE regno='$user' AND dob='$pass'";
    $res = mysqli_query($conn,$sql);
    if(mysqli_num_rows($res)==1){
      $_SESSION['student']=$user;
      header("Location: student_dashboard.php");
    }
  }

  echo "<script>alert('Invalid Login');</script>";
}
?>
