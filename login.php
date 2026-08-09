<?php
session_start();
include('includes/db_connect.php');
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $stmt = $conn->prepare("SELECT id, full_name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["full_name"];
            $_SESSION["user_email"] = $user["email"];
            header("Location: dashboard/index.php");
            exit();
        } else {
            $message = "<div class='alert alert-danger'>Incorrect password.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Email not found.</div>";
    }
}
include('includes/header.php');
include('includes/navbar.php');
?>

<section class="login-page">
<div class="container">
<div class="row align-items-center g-5">
<div class="col-lg-6">
<div class="login-image">
    <img
    src="assets/images/login.jpg"
    class="img-fluid rounded-4"
    alt="Login Illustration"
    style="opacity:1.0; filter:brightness(150%);">
</div>
</div>
<div class="col-lg-6">
<div class="login-card">
<div class="hero-badge">
<i class="fa-solid fa-heart-pulse"></i>
Welcome Back
</div>
<h2>Login To FamilyCare</h2>
<p>
Access your family's medicines, reminders and health records securely.
</p>
<form method="POST" action="" id="loginForm">
<div class="form-group floating-group">
<?php echo $message; ?>
<input
type="email"
name="email"
id="email"
class="form-control"
placeholder=" "
required>
<label for="email">Email Address</label>
<small class="error-message" id="emailError"></small>
</div>
<div class="form-group floating-group">
<div class="password-box">

<input
type="password"
name="password"
id="password"
class="form-control"
placeholder=" "
required>

<label for="password">Password</label>
<button
type="button"
id="togglePassword"
class="password-toggle">
<i class="fa-solid fa-eye"></i>
</button>
<small class="error-message" id="passwordError"></small>
</div>
</div>
<div class="login-options">
<div>
<input type="checkbox">
Remember Me
</div>
<a href="forget_password.php">Forgot Password?</a>
</div>
<button
type="submit"
id="loginBtn"
class="btn btn-primary-custom w-100">

<span class="btn-text">Login</span>
<span class="spinner-border spinner-border-sm d-none"
id="loginSpinner"></span>
</button>
</form>
<div class="register-link">
Don't have an account?
<a href="register.php">
Register
</a>
</div>
</div>
</div>
</div>
</div>
</section>
<?php
include('includes/footer.php');
?>