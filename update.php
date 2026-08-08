<?php
require_once("includes/auth.php");
require_once("includes/header.php");
include_once("includes/config.php");
// $id= $_POST['id'];
if (!isset($_POST['update'])) {
    header("Location:index.php");
    exit();
}
$id = $_POST['id'];
$errors = [];

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$gender = $_POST['gender'] ?? '';
$course = $_POST['course'];

$oldFile = $_POST['oldFile'];
$fileName = $_FILES['myFile']['name'];
$tempName = $_FILES['myFile']['tmp_name'];
$fileSize = $_FILES['myFile']['size'];
$folder = "images/" . $fileName;
// extension check
$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
// allowed extension
$allowed = ['jpg', 'jpeg', 'png'];

//  validation
if (empty($name)) {
    $errors['name'] = "Please enter Name";
} elseif (strlen($name) < 3) {
    $errors['name'] = "Name must be at least 3 characters";
} elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors['name'] = "Only letters are allowed";
}

if (empty($email)) {
    $errors['email'] = "Please enter Email";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Please enter valid Email";
}
if (empty($phone)) {
    $errors['phone'] = "phone required";
} elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors['phone'] = "Enter valid phone number";
}
// validation
if (empty($address)) {
    $errors['address'] = "Please enter address";
}
if (empty($gender)) {
    $errors['gender'] = "Please enter gender";
}
if (empty($course)) {
    $errors['course'] = "Please enter course";
}

if (!empty($fileName)) {
    if (!in_array($extension, $allowed)) {
        $errors['myFile'] = "only JPG, JPEG and PNG files are allowed";
    } elseif ($fileSize > 2 * 1024 * 1024) {
        $errors['myFile'] = "Image size must be less then 2 MB";
    }
}

// if errors
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['oldData'] = $_POST;
    header("Location:edit.php?id=" . $id);
    exit();
} else {
    //  duplicate email check
    $checkQuery = "select id from studentsdata2 where email =? and id != ?";
    $stmt = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($stmt, "si", $email, $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['errors']['email'] = "Email already exists";
        $_SESSION['oldData'] = $_POST;
        header("Location:edit.php?id=" . $id);
        exit();
    }

    if (empty($fileName)) {
        $fileName = $oldFile;
    } else {
        // sql queru execution start
        if (move_uploaded_file($tempName, $folder)) {
            // unlink("images/".$oldFile); or more secure code is
            if (file_exists("images/" . $oldFile)) {
                unlink("images/" . $oldFile);
            }
        } else {
            $_SESSION['failed'] = "Failed to upload an image";
            header("Location:edit.php?id=" . $id);
            exit();
        }
    }

    $updateQuery = "update studentsdata2 set 
        name=?,
        email=?,
        phone=?,
        address=?,
        gender=?,
        course=?,
        file=?
        where id=? ";
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, "sssssssi", $name, $email, $phone, $address, $gender, $course, $fileName, $id);
    $result = mysqli_stmt_execute($stmt);
    if ($result) {
        $_SESSION['success'] = "Student updated successfully";
        header("Location:index.php#message");
        exit();
    } else {
        $_SESSION['failed'] = "Failed to update student" . mysqli_error($conn);
        header("Location:edit.php?id=" . $id);
        exit();
    }
}
