<?php
session_start();
include_once("includes/config.php");
if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit();
}
$id = $_GET['id'];
$selectQuery = "select file from studentsdata2 where id=?";
$stmt = mysqli_prepare($conn, $selectQuery);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $image = $row['file'];
    if (file_exists("images/" . $image)) {
        unlink("images/" . $image);
    }
    $deleteQuery = "delete from studentsdata2 where id =?";
    $stmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    if ($result) {
        $_SESSION['success'] = 'Data deleted successfully';
    } else {
        $_SESSION['failed'] = "Failed to delete data." . mysqli_error($conn);
    }
    header("Location:index.php#message");
    exit();
} else {
    $_SESSION['failed'] = "Record not found";
    header("Location:index.php#message");
    exit();
}
