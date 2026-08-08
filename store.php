<?php
session_start();
include_once("includes/config.php");
$errors = [];

if (isset($_POST['add-student'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $gender = $_POST['gender'] ?? '';
    $course = $_POST['course'];
    // print_r($_FILES['myFile']);
    $fileName = time() . "_" . $_FILES['myFile']['name'];
    $tempName = $_FILES['myFile']['tmp_name'];
    $fileSize = $_FILES['myFile']['size'];
    $folder = "images/" . $fileName;

    // extension check
    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    // allowed extension
    $allowed = ['jpg', 'jpeg', 'png'];

    // validation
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
        $errors['email'] = "Please Enter valid email";
    }

    if (empty($phone)) {
        $errors['phone'] = "phone required";
    }
    if (empty(!$phone) && !preg_match("/^[0-9]{10}$/", $phone)) {
        $errors['phone'] = "enter valid phone";
    }
    if (empty($address)) {
        $errors['address'] = "Please enter address";
    }
    if (empty($gender)) {
        $errors['gender'] = "Please enter gender";
    }
    if (empty($course)) {
        $errors['course'] = "Please enter course";
    }


    if (empty($_FILES['myFile']['name'])) {
        $errors['myFile'] = "Please select an image";
    } elseif (!in_array($extension, $allowed)) {
        $errors['myFile'] = "only JPG, JPEG and PNG files are allowed";
    } elseif ($fileSize > 2 * 1024 * 1024) {
        $errors['myFile'] = "Image size must be less then 2 MB";
    }

    // if errors
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['oldData'] = $_POST;
        header("Location:addstudent.php");
        exit();
    } else {
        //  duplicate email check 
        $checkQuery = "select id from studentsdata2 where email=?";
        $stmt = mysqli_prepare($conn, $checkQuery);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['errors']['email'] = "Email already exists.";
            $_SESSION['oldData'] = $_POST;
            header("Location:addstudent.php");
            exit();

            //    2nd we can write also this type
            // $errors['email'] = "Email already exists.";

            // $_SESSION['errors'] = $errors;
            // $_SESSION['oldData'] = $_POST;

            // header("Location:addstudent.php");
            // exit();
        }

        // file upload 
        if (move_uploaded_file($tempName, $folder)) {
            // sql queru execution start
            $insertQuery = "insert into studentsdata2(name,email, phone,address,gender,course, file)values(?,?,?,?,?,?,?)";
            $stmt = mysqli_prepare($conn, $insertQuery);
            mysqli_stmt_bind_param($stmt, "sssssss", $name, $email, $phone, $address, $gender, $course, $fileName);
            $result = mysqli_stmt_execute($stmt);
            if ($result) {
                $_SESSION['success'] = "Student added successfully.";
                header("Location:index.php#message");
                exit();
            } else {
                $_SESSION['failed'] = "Failed to add student." . mysqli_error($conn);
                header("Location:addstudent.php");
                exit();
            }
        } else {
            $_SESSION['failed'] = "Failed to upload image";
            header("Location:addstudent.php");
            exit();
        }
    }
}
