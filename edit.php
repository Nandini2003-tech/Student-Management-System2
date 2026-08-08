<?php
require_once("includes/auth.php");
include_once("includes/config.php");
require_once("includes/header.php");
require_once("includes/navbar.php");

if (!isset($_GET['id'])) {
   header("Location:index.php");
   exit();
}

$id = $_GET['id'];
$sql = "select * from studentsdata2 where id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (mysqli_num_rows($result) > 0) {
   $row = mysqli_fetch_assoc($result);
} else {
   echo "no data found";
}
$gender = $_SESSION['oldData']['gender'] ?? $row['gender'] ?? '';
$course = $_SESSION['oldData']['course'] ?? $row['course'] ?? '';

?>
<div class="container py-2 py-md-4">
   <?php if (isset($_SESSION['failed'])) { ?>
      <div class="alert alert-danger alert-dismissible fade show">
         <?php echo $_SESSION['failed']; ?>
         <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
   <?php
      unset($_SESSION['failed']);
   }
   ?>
   <div class="row justify-content-center">
      <div class="col-md-8 col-lg-10">
         <div class="card shadow light-yellow">
            <div class="card-header bg-warning text-dark">
               <h3 class="text-center m-0">Update Student</h3>
            </div>
            <div class="card-body px-4">
               <form action="update.php" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="id" value="<?php echo $row['id'] ?? ''; ?>">

                  <div class="row mb-4 mb-sm-3">
                     <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input class="form-control <?php echo isset($_SESSION['errors']['name']) ? 'is-invalid' : ''; ?>" type="text" name="name"
                           value="<?php echo $_SESSION['oldData']['name'] ?? $row['name'] ?? '' ?>">
                        <div class="invalid-feedback">
                           <?php
                           if (isset($_SESSION['errors']['name'])) {
                              echo "<small>" . $_SESSION['errors']['name'] . "</small>";
                           }
                           ?>
                        </div>
                     </div>

                     <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input class="form-control <?php echo isset($_SESSION['errors']['email']) ? 'is-invalid' : ''; ?>" type="email" name="email"
                           value="<?php echo $_SESSION['oldData']['email'] ?? $row['email'] ?? '' ?>">
                        <div class="invalid-feedback">
                           <?php
                           if (isset($_SESSION['errors']['email'])) {
                              echo "<small>" . $_SESSION['errors']['email'] . "</small>";
                           }
                           ?>
                        </div>

                     </div>
                  </div>

                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input class="form-control <?php echo isset($_SESSION['errors']['phone']) ? 'is-invalid' : ''; ?>" type="number" name="phone"
                           value="<?php echo $_SESSION['oldData']['phone'] ?? $row['phone'] ?? '' ?>">
                        <div class="invalid-feedback">
                           <?php
                           if (isset($_SESSION['errors']['phone'])) {
                              echo "<small>" . $_SESSION['errors']['phone'] . "</small>";
                           }
                           ?>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <label class="form-label">Course</label>
                        <select class="form-control <?php echo isset($_SESSION['errors']['course']) ? 'is-invalid' : ''; ?>" name="course">
                           <option value="">Choose course</option>
                           <option value="bsc"
                              <?php echo $course == 'bsc' ? 'selected' : '' ?>>Bsc</option>
                           <option value="msc"
                              <?php echo $course == 'msc' ? '
                              selected' : '' ?>>Msc</option>
                        </select>
                        <div class="invalid-feedback">
                           <?php
                           if (isset($_SESSION['errors']['course'])) {
                              echo $_SESSION['errors']['course'];
                           }
                           ?>
                        </div>
                     </div>
                  </div>

                  <div class="row mb-3">
                     <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea class="form-control <?php echo isset($_SESSION['errors']['address']) ? 'is-invalid' : ''; ?>" name="address"><?php echo $_SESSION['oldData']['address'] ?? $row['address'] ?? '' ?></textarea>
                        <div class="invalid-feedback">
                           <?php
                           if (isset($_SESSION['errors']['address'])) {
                              echo $_SESSION['errors']['address'];
                           }
                           ?>
                        </div>
                     </div>
                  </div>

                  <label class="form-label d-block">Gender</label>
                  <div class="d-flex flex-wrap mb-3 gap-sm-4">
                     <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="male"
                           <?php echo $gender  == 'male' ? 'checked' : '' ?>>
                        <label class="form-check-label">Male</label>
                     </div>

                     <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="female"
                           <?php echo $gender == 'female' ? 'checked' : '' ?>>
                        <label class="form-check-label">Female</label>
                     </div>

                     <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="other"
                           <?php echo $gender == 'other' ? 'checked' : '' ?>>
                        <label class="form-check-label">Other</label>
                     </div>
                     <div class="small text-danger mt-1">
                        <?php
                        if (isset($_SESSION['errors']['gender'])) {
                           echo $_SESSION['errors']['gender'];
                        }
                        ?>
                     </div>
                  </div>

                  <label class="form-label">Current Image</label>
                  <img src="images/<?php echo $row['file'] ?? '' ?>" width="60" alt="" class="mx-5">
                  <input type="hidden" name="oldFile" value="<?php echo $row['file'] ?? '' ?>">
                  <br>
                  <label class="form-label mt-3">New image</label>
                  <input class="form-control <?php echo isset($_SESSION['errors']['myFile']) ? 'is-invalid' : ''; ?>" type="file" name="myFile">
                  <div class="invalid-feedback">
                     <?php
                     if (isset($_SESSION['errors']['myFile'])) {
                        echo $_SESSION['errors']['myFile'];
                     }
                     ?>
                  </div>

                  <div class="text-center">
                     <button type="submit" name="update" class="btn btn-warning mt-3 px-5 py-2">Update Student</button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
<?php
unset($_SESSION['errors']);
unset($_SESSION['oldData']);
require_once("includes/footer.php");
?>