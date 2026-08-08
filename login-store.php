<?php
session_start();
include_once("includes/config.php");

$errors = [];
if (isset($_POST['login'])) {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  //  validation
  if (empty($email)) {
    $errors['emailError'] = "Please enter Email";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['emailError'] = "Please enter valid Email";
  }

  if (empty($password)) {
    $errors['passwordError'] = "Please enter Password";
  } elseif (strlen($password) < 6) {
    $errors['passwordError'] = "Password length must be at least 6 digits";
  }


  // if errors
  if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['oldValue'] = $_POST;
    header("Location:login.php");
    exit();
  } else {
    $sql = "select * from admins where email=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      $pass = password_verify($password, $row['password']);
      if ($pass) {

        //  login success
        $_SESSION['success'] = "Login success";
        $_SESSION['adminId'] = $row['id'];
        $_SESSION['adminName'] = $row['name'];
        $_SESSION['adminEmail'] = $row['email'];
        header("Location:index.php#message");
        exit();
      } else {
        $_SESSION['failed'] = "Invalid email or password";
        header("Location:login.php");
        exit();
      }
    } else {
      $_SESSION['failed'] = "Invalid email or password";
      $_SESSION['oldValue'] = $_POST;
      header("Location:login.php");
      exit();
    }
  }
}
