<?php
require("includes/db_connect.php");
$message = "";
$success = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = trim($_POST["email"]);
    $full_name = trim($_POST["full_name"]);
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];
    if(empty($email) || empty($full_name) || empty($new_password) || empty($confirm_password)){
        $message = "<div class='alert alert-danger'>
                        Please fill in all fields.
                    </div>";
    }elseif($new_password !== $confirm_password){
        $message = "<div class='alert alert-danger'>
                        Passwords do not match.
                    </div>";
    }elseif(strlen($new_password) < 6){
        $message = "<div class='alert alert-danger'>
                        Password must be at least 6 characters long.
                    </div>";

    }else{
        $stmt = $conn->prepare("
            SELECT id
            FROM users
            WHERE email = ?
            AND full_name = ?
        ");
        $stmt->bind_param("ss", $email, $full_name);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows == 0){
            $message = "<div class='alert alert-danger'>
                            Email or full name is incorrect.
                        </div>";
        }else{
            $user = $result->fetch_assoc();
            $hashed_password = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );
            $update = $conn->prepare("
                UPDATE users
                SET password = ?
                WHERE id = ?
            ");
            $update->bind_param(
                "si",
                $hashed_password,
                $user["id"]
            );
            if($update->execute()){
                $success = "<div class='alert alert-success'>
                                Password changed successfully.
                                <br>
                                <a href='login.php' class='alert-link'>
                                    Click here to login.
                                </a>
                            </div>";
            }else{
                $message = "<div class='alert alert-danger'>
                                Something went wrong. Please try again.
                            </div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
```
<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">
<title>Forgot Password | FamilyCare</title>
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet">
<link
    rel="stylesheet"
    href="assets/css/styles.css">
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
```
</head>
<body>
<section class="login-page">
```
<div class="container">
    <div class="row align-items-center g-5">
        <!-- LEFT SIDE -->
        <div class="col-lg-6">
            <div class="login-image">
                <img
                    src="assets/images/login.jpg"
                    class="img-fluid rounded-4"
                    alt="Password Reset Illustration">
            </div>
        </div>
        <!-- RIGHT SIDE -->
        <div class="col-lg-6">
            <div class="login-card">
                <div class="hero-badge">
                    <i class="fa-solid fa-key"></i>
                    Reset Password
                </div>
                <h2>
                    Forgot Your Password?
                </h2>
                <p>
                    Enter your account details and create a new password.
                </p>
                <?php
                echo $message;
                echo $success;
                ?>
                <?php if(empty($success)){ ?>
                <form method="POST">
                    <!-- Full Name -->
                    <div class="mb-3">
                        <label class="form-label">
                            Full Name
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input
                                type="text"
                                name="full_name"
                                class="form-control"
                                placeholder="Enter your full name"
                                required>
                        </div>
                    </div>
                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">
                            Email Address
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                required>
                        </div>
                    </div>
                    <!-- New Password -->
                    <div class="mb-3">
                        <label class="form-label">
                            New Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input
                                type="password"
                                name="new_password"
                                class="form-control"
                                placeholder="Enter new password"
                                minlength="6"
                                required>
                        </div>
                    </div>
                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label class="form-label">
                            Confirm New Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                placeholder="Confirm new password"
                                minlength="6"
                                required>
                        </div>
                    </div>
                    <!-- Reset Button -->
                    <button
                        type="submit"
                        class="btn btn-primary-custom w-100">
                        <i class="fa-solid fa-key"></i>
                        Reset Password
                    </button>
                </form>
                <?php } ?>
                <div class="text-center mt-4">
                    <a href="login.php">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
```
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>