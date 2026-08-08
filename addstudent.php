<?php
require_once("includes/auth.php");
include_once("includes/config.php");
require_once("includes/header.php");
include_once("includes/navbar.php");
?>

<div class="container py-2 py-md-4">
  <?php
  if (isset($_SESSION['failed'])) { ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?php echo $_SESSION['failed']; ?>
      <button type="button" class="btn-close"
        data-bs-dismiss="alert"></button>
    </div>
  <?php
    unset($_SESSION['failed']);
  }
  ?>
  <div class="row justify-content-center align-items-md-center">
    <div class="col-12  col-md-10">
      <div class="card shadow light-green">
        <div class="card-header bg-success text-white">
          <h3 class="text-center fw-bold m-0">Add New Student</h3>
          <p class="text-center text-md-start mb-0 mt-1">
            Fill the student details below.
          </p>
        </div>
        <div class="card-body p-3 p-md-4 ">
          <form action="store.php" method="post"
            enctype="multipart/form-data">

            <div class="row mb-4 mb-sm-3">
              <div class="col-md-6">
                <label class="form-label">Name</label>
                <input class="form-control <?php echo isset($_SESSION['errors']['name']) ? 'is-invalid' : ''; ?>"
                  type="text" name="name"
                  value="<?php echo $_SESSION['oldData']['name'] ?? '' ?>">

                <?php
                if (isset($_SESSION['errors']['name'])) {
                ?>
                  <small class="invalid-feedback">
                    <?php echo $_SESSION['errors']['name']; ?>
                  </small>
                <?php
                }
                ?>
              </div>

              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input class="form-control <?php echo isset($_SESSION['errors']['email']) ? 'is-invalid' : ''; ?>"
                  type="email" name="email" value="<?php echo $_SESSION['oldData']['email'] ?? '' ?>">
                <!-- error -->
                <?php
                if (isset($_SESSION['errors']['email'])) {
                ?>
                  <small class="invalid-feedback">
                    <?php echo $_SESSION['errors']['email']; ?>
                  </small>
                <?php
                } ?>
              </div>
            </div>

            <div class="row mb-4 mb-sm-3">
              <div class="col-md-6">
                <label class="form-label">phone</label>
                <input class="form-control <?php echo isset($_SESSION['errors']['phone']) ? 'is-invalid' : ''; ?>" type="tel" name="phone"
                  value="<?php echo $_SESSION['oldData']['phone'] ?? '' ?>">
                <small class="invalid-feedback">
                  <?php
                  if (isset($_SESSION['errors']['phone'])) {
                    echo $_SESSION['errors']['phone'];
                  } ?>
                </small>
              </div>

              <div class="col-md-6">
                <label class="form-label">Course</label>
                <select class="form-select <?php echo isset($_SESSION['errors']['course']) ? 'is-invalid' : ''; ?>" name="course">
                  <option value="">Choose course</option>
                  <option value="bsc"
                    <?php echo ($_SESSION['oldData']['course'] ?? '') == 'bsc' ? 'selected' : '' ?>>Bsc</option>
                  <option value="msc"
                    <?php echo ($_SESSION['oldData']['course'] ?? '') == 'msc' ? 'selected' : '' ?>>Msc</option>
                </select>
                <small class="invalid-feedback">
                  <?php
                  if (isset($_SESSION['errors']['course'])) {
                    echo $_SESSION['errors']['course'];
                  }
                  ?>
                </small>
              </div>

            </div>
            <div class="row mb-3">
              <div class="col-12">
                <label class="form-label">address</label>
                <textarea class="form-control <?php echo isset($_SESSION['errors']['address']) ? 'is-invalid' : ''; ?>" name="address"><?php echo $_SESSION['oldData']['address'] ?? '' ?></textarea>

                <small class="invalid-feedback">
                  <?php
                  if (isset($_SESSION['errors']['address'])) {
                    echo $_SESSION['errors']['address'];
                  }
                  ?>
                </small>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-12">
                <!-- Gender -->
                <label class="form-label d-block">Gender</label>
                <div class="d-flex flex-wrap gap-sm-4">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="male"
                      <?php echo ($_SESSION['oldData']['gender'] ?? '') == 'male' ? 'checked' : '' ?>>
                    <label class="form-check-label">Male</label>
                  </div>

                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="female"
                      <?php echo (($_SESSION['oldData']['gender'] ?? '') == 'female') ? 'checked' : '' ?>>
                    <label class="form-check-label">Female</label>
                  </div>

                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="other"
                      <?php echo ($_SESSION['oldData']['gender'] ?? '') == 'other' ? 'checked' : '' ?>>
                    <label class="form-check-label">Other</label>
                  </div>
                </div>
                <?php
                if (isset($_SESSION['errors']['gender'])) { ?>
                  <div class="text-danger small mt-1">
                    <?php echo $_SESSION['errors']['gender']; ?>
                  </div>
                <?php  }
                ?>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-12">
                <!-- Image -->
                <label class="form-label mt-2">Upload Student Image</label>
                <input type="file" class="form-control <?php echo isset($_SESSION['errors']['myFile']) ? 'is-invalid' : ''; ?>" name="myFile">
                <small class="invalid-feedback">
                  <?php
                  if (isset($_SESSION['errors']['myFile'])) {
                    echo $_SESSION['errors']['myFile'];
                  }
                  ?>
                </small>
              </div>
            </div>
            <div class="text-center">
              <button type="submit" name="add-student" class="btn btn-success px-5 py-2 mt-3">Add Student</button>
            </div>
          </form>
        </div>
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