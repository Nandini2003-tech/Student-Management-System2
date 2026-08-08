<?php
session_start();
include_once("includes/config.php");
require_once("includes/header.php");
?>
<style>
    body {
        padding-top: 0 !important;
    }
</style>

<div class="container vh-100">
    <div class="row justify-content-center align-items-center vh-100">
        <div class=" col-12 col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h3 class="fw-medium">Student Management System</h3>
                    <p class="text-muted mb-0">Welcome Back! Login to continue.</p>
                </div>

                <div class="card-body px-4">
                    <?php
                    if (isset($_SESSION['success'])) {
                    ?>
                        <div class="alert py-2 alert-success alert-dismissible fade show" role="alert">
                            <?php
                            echo $_SESSION['success'];
                            unset($_SESSION['success']);
                            ?>
                            <button type="button" class="btn-close pt-1" data-bs-dismiss="alert"></button>
                        </div>
                    <?php
                    }
                    ?>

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


                    <form action="login-store.php" method="post">
                        <div class="mb-2">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                class="form-control <?php echo isset($_SESSION['errors']['emailError']) ? 'is-invalid' : ''; ?>"
                                value="<?php echo $_SESSION['oldValue']['email'] ?? '' ?>">
                            <small class="invalid-feedback">
                                <?php if (isset($_SESSION['errors']['emailError'])) {
                                    echo $_SESSION['errors']['emailError'];
                                } ?>
                            </small>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control <?php echo isset($_SESSION['errors']['passwordError']) ? 'is-invalid' : ''; ?>">
                            <small class="invalid-feedback">
                                <?php if (isset($_SESSION['errors']['passwordError'])) {
                                    echo $_SESSION['errors']['passwordError'];
                                } ?>
                            </small>
                        </div>
                        <div>
                            <input type="submit" value="Login" class="btn btn-primary py-2 w-100 fw-semibold" name="login">
                        </div>

                        <div class="mt-2 text-center">
                            <p>Don't have an account? <a href="register.php">Register</a></p>
                        </div>
                        <div class="alert alert-info p-1">
                            <strong>Demo Login</strong>
                            <br>
                            Email: admin@gmail.com
                            <br>
                            Password: admin@123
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