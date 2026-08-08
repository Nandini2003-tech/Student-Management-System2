<?php
session_start();
include_once("includes/config.php");
$errors = [];
if (isset($_POST['register'])) {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);
  $confirmPass = trim($_POST['ConfirmPass']);

  //  validation
  if (empty($name)) {
    $errors['nameError'] = "Please enter Name";
  } elseif (strlen($name) < 3) {
    $errors['nameError'] = "Name must be at least 3 characters";
  } elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors['nameError'] = "Only letters are allowed";
  }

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

  if (empty($confirmPass)) {
    $errors['confirmPassError'] = "Please enter confirm password";
  } elseif ($password != $confirmPass) {
    $errors['confirmPassError'] = "Passwords do not match";
  }

  // if errors
  if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['oldValue'] = $_POST;
    header("Location:register.php");
    exit();
  } else {
    // duplicate email check
    $emailCheck = "select email from admins where email=?";
    $stmt = mysqli_prepare($conn, $emailCheck);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
      $errors['emailError'] = "Email already exists";
      $_SESSION['errors'] = $errors;
      $_SESSION['oldValue'] = $_POST;
      header("Location:register.php");
      exit();
    } else {
      $hashPassword = password_hash($password, PASSWORD_DEFAULT);
      $sql = "insert into admins(name, email, password)values(?,?,?)";
      $stmt = mysqli_prepare($conn, $sql);
      mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashPassword);
      $result = mysqli_stmt_execute($stmt);

      if ($result) {
        $_SESSION['success'] = "Registration successful. Please login";
        header("Location:login.php");
        exit();
      } else {
        $_SESSION['failed'] = "Failed to register data";
        header("Location:register.php");
        exit();
      }
    }
  }
}
