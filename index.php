<?php
require_once("includes/auth.php");
include_once("includes/config.php");
require_once("includes/header.php");
include_once("includes/navbar.php");
?>

<?php
$totalStu = "select count(*) as total from studentsdata2";
$stmt = mysqli_prepare($conn, $totalStu);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$totalStudents = mysqli_fetch_assoc($result);

// female
$femaleQuery = "select count(*) as total from studentsdata2 where gender=?";
$stmt = mysqli_prepare($conn, $femaleQuery);
$gender = "female";
mysqli_stmt_bind_param($stmt, "s", $gender);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$totalFemale = mysqli_fetch_assoc($result);

// Male
$MaleQuery = "select count(*) as total from studentsdata2 where gender=?";
$stmt = mysqli_prepare($conn, $MaleQuery);
$gender = "male";
mysqli_stmt_bind_param($stmt, "s", $gender);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$totalMale = mysqli_fetch_assoc($result);

// course
$courseQuery = "select COUNT(DISTINCT course) as total from studentsdata2";
$stmt = mysqli_prepare($conn, $courseQuery);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$totalCourses = mysqli_fetch_assoc($result);

?>

<!-- dashboard start-->
<div class="container mt-0">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Dashboard</h2>
            <p class="text-muted">
                Welcome back, <?php
                                if (isset($_SESSION['adminName'])) {
                                    echo $_SESSION['adminName'] ?? 'Admin';
                                }
                                ?> 👋
            </p>
        </div>
        <div class="col-md-4 text-md-end mt-2 mb-4 mt-md-0">
            <a href="addstudent.php" class="btn btn-success"><i class="bi bi-plus-circle"> </i>Add Student</a>
        </div>
    </div>
    <!-- dashboard end -->

    <!-- card start -->
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card bg-info-subtle dashboard-card shadow-sm text-center p-4 h-100">
                <i class="bi bi-person-add fs-2"></i>
                <h4>Total Students</h4>
                <b class="text-success fw-bold fs-1"><?php echo $totalStudents['total']; ?></b>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-primary-subtle dashboard-card shadow-sm text-center p-4 h-100">
                <i class="bi bi-book-half fs-2"></i>
                <h4>Total Courses</h4>
                <b class="fw-bold fs-1 text-primary"><?php echo $totalCourses['total']; ?></b>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-secondary-subtle dashboard-card shadow-sm text-center p-4 h-100">
                <i class="bi bi-gender-male fs-2 "></i>
                <h4>Total Male</h4>
                <b class="fw-bold fs-1"><?php echo $totalMale['total']; ?></b>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger-subtle shadow-sm text-center p-4 h-100">
                <i class="bi bi-gender-female fs-2"></i>
                <h4>Total Female</h4>
                <b class="fw-bold fs-1 text-danger"><?php echo $totalFemale['total']; ?></b>
            </div>
        </div>
    </div>
    <!-- card end -->
    <!-- success update delete alerts -->
    <div id="message">

        <?php if (isset($_SESSION['success'])) { ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php
            unset($_SESSION['success']);
        }
        ?>
        <!-- delete msg failed show -->
        <?php if (isset($_SESSION['failed'])) { ?>
            <div class="alert alert-alert-warning alert-dismissible fade show">
                <?php echo $_SESSION['failed']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php
            unset($_SESSION['failed']);
        }
        ?>
    </div>
    <!-- success update delete alerts end -->

    <!-- search from start -->
    <div class="row">
        <div class="col-md-12 mb-3">
            <form method="get">
                <div class="d-flex gap-2">
                    <input class="form-control border-dark-subtle py-2" type="text" name="search" placeholder="Search by name, email, course..." value="<?php echo $_GET['search'] ?? '' ?>">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1 fs-5"></i> </button>

                    <!-- reset button -->
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise me-1 fs-5"></i>
                    </a>
                </div>
            </form>
        </div>
        <!-- search from end -->
    </div>

    <?php
    // search query logic
    $search = $_GET['search'] ?? '';
    if (!empty($search)) {
        $searchQuery = "select * from studentsdata2 where
     address like ?
     or name like ?
     or address like ?
     or gender = ?
     or course = ?
     ";
        $stmt = mysqli_prepare($conn, $searchQuery);
        $searchValue = "%" . $search . "%";
        mysqli_stmt_bind_param($stmt, "sssss", $searchValue, $searchValue, $searchValue, $search, $search);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    } else {
        // get data from db
        $sql = "select * from studentsdata2";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
    if (mysqli_num_rows($result) > 0) {
    ?>
        <div class="card" id="students-record">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2>Students Records</h2>
                <p class="text-muted">Total Records : <?php echo $totalStudents['total']; ?></p>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table text-center align-middle table-light table-bordered table-striped table-hover">
                        <thead class="table-dark fw-semibold  text-capitalize">
                            <tr>
                                <th>id</th>
                                <th>name</th>
                                <th>email</th>
                                <th>phone</th>
                                <th>address</th>
                                <th>gender</th>
                                <th>course</th>
                                <th>file</th>
                                <th>actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <tr>
                                    <td><?php echo $row['id'] ?? '' ?></td>
                                    <td><?php echo $row['name'] ?? '' ?></td>
                                    <td><?php echo $row['email'] ?? '' ?></td>
                                    <td><?php echo $row['phone'] ?? '' ?></td>
                                    <td><?php echo $row['address'] ?? '' ?></td>
                                    <td><?php echo $row['gender'] ?? '' ?></td>
                                    <td><?php echo $row['course'] ?? '' ?></td>
                                    <td><img src="images/<?php echo $row['file'] ?>" width="60" class="rounded" alt=""></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a class="btn btn-warning btn-sm" href="edit.php?id=<?php echo $row['id']; ?>"><i class="bi bi-pencil-square"></i></a>
                                            <a class="btn btn-danger btn-sm" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure to delete record?')"><i class="bi bi-trash3"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>
<?php
    } else {
?>
    <div class="alert alert-alert-warning">
        <?php echo "No student records found."; ?>
    </div>
<?php
    }
?>
<footer class="text-center py-3 mt-4 bg-dark text-white border-top">
    © 2026 Student Management System
</footer>
<?php
require_once("includes/footer.php");
?>