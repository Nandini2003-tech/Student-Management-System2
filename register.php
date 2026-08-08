<?php
session_start();
require_once("includes/header.php");
include_once("includes/config.php");
?>
<style>
    body {
        padding-top: 0 !important;
    }
</style>

<div class="container pt-5 pb-2">
    <div class="row align-items-center justify-content-center">
        <div class="col-12 col-md-10 col-lg-8 col-xl-6">
            <div class="card  shadow rounded">
                <div class="card-header text-center">
                    <h4 class="fw-medium mb-1">Student Management System</h4>
                    <p class="text-muted mb-0">Create Your Account</p>
                </div>
                <div class="card-body px-4">
                    <?php
                    if (isset($_SESSION['failed'])) {
                    ?>
                        <div class="alert alert-danger alert-dismissible py-2 fade show" role="alert">
                            <?php
                            echo $_SESSION['failed'];
                            unset($_SESSION['failed']);
                            ?>
                            <button type="button" class="btn-close pt-1" data-bs-dismiss="alert"></button>
                        </div>
                    <?php
                    }
                    ?>
                    <form action="register-store.php" method="post">
                        <div class="mb-2">
                            <label class="form-label mb-1">Name</label>
                            <input type="text" name="name"
                                class="form-control form-control-sm <?php echo isset($_SESSION['errors']['nameError']) ? 'is-invalid' : ''; ?>"
                                value="<?php echo $_SESSION['oldValue']['name'] ?? '' ?>">

                            <small class="invalid-feedback">
                                <?php if (isset($_SESSION['errors']['nameError'])) {
                                    echo $_SESSION['errors']['nameError'];
                                } ?>
                            </small>
                        </div>

                        <div class="mb-2">
                            <label class="form-label mb-1">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm <?php echo isset($_SESSION['errors']['emailError']) ? 'is-invalid' : ''; ?>"
                                value="<?php echo $_SESSION['oldValue']['email'] ?? '' ?>">
                            <small class="invalid-feedback">
                                <?php if (isset($_SESSION['errors']['emailError'])) {
                                    echo $_SESSION['errors']['emailError'];
                                } ?>
                            </small>
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1">Password</label>
                            <input type="password" name="password" class="form-control form-control-sm <?php echo isset($_SESSION['errors']['passwordError']) ? 'is-invalid' : ''; ?>">

                            <small class="invalid-feedback">
                                <?php if (isset($_SESSION['errors']['passwordError'])) {
                                    echo $_SESSION['errors']['passwordError'];
                                } ?>
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label mb-1">Confirm Password</label>
                            <input type="password" class="form-control form-control-sm <?php echo isset($_SESSION['errors']['confirmPassError']) ? 'is-invalid' : ''; ?>" name="ConfirmPass">
                            <small class="invalid-feedback">
                                <?php if (isset($_SESSION['errors']['confirmPassError'])) {
                                    echo $_SESSION['errors']['confirmPassError'];
                                } ?>
                            </small>
                        </div>
                        <div class="d-grid">
                            <input type="submit" class="btn btn-success py-2 fw-semibold " name="register" value="Register">
                        </div>
                        <div class="mt-2">
                            <p class="text-center">Already have an account? <a href="login.php">Login</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
unset($_SESSION['errors']);
unset($_SESSION['oldValue']);
require_once("includes/footer.php");
?>