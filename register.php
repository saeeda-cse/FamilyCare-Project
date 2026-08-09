<?php
include('includes/db_connect.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "<div class='alert alert-danger'>
                    Please enter a valid email address.
                </div>";
} elseif ($password !== $confirm_password) {
    $message = "<div class='alert alert-danger'>
                    Passwords do not match.
                </div>";

    } else {

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "<div class='alert alert-danger'>
                            Email already exists.
                        </div>";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = $conn->prepare(
                "INSERT INTO users (full_name, email, password)
                 VALUES (?, ?, ?)"
            );

            $insert->bind_param(
                "sss",
                $full_name,
                $email,
                $hashedPassword
            );

            if ($insert->execute()) {

                header("Location: login.php?registered=1");
                exit();

            } else {

                $message = "<div class='alert alert-danger'>
                                Registration failed.
                            </div>";
            }
        }
    }
}

include('includes/header.php');
include('includes/navbar.php');
?>
<section class="auth-section">
    <div class="container">
        <div class="auth-card">
            <div class="auth-image">
                <i class="fa-solid fa-user-plus auth-big-icon"></i>
                <h2>Create Your Account</h2>
                <p>
                    Start managing medicines for your entire family in one secure place.
                </p>
            </div>
            <div class="auth-form">
                <div class="section-title text-start mb-4">
                    <h2>Create Account</h2>
                    <p>Join FamilyCare today.</p>
                </div>
                <form action="" method="POST" id="registerForm">
                    <?php echo $message; ?>
                    <div class="form-group floating-group">
    <input
        type="text"
        name="full_name"
        id="full_name"
        class="form-control"
        placeholder=" "
        required>
    <label for="full_name">Full Name</label>
    <small class="error-message" id="nameError"></small>
</div>
<div class="form-group floating-group">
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
<div class="form-group floating-group">
    <div class="password-box">

        <input
            type="password"
            name="confirm_password"
            id="confirm_password"
            class="form-control"
            placeholder=" "
            required>

        <label for="confirm_password">Confirm Password</label>

        <button
            type="button"
            id="toggleConfirmPassword"
            class="password-toggle">

            <i class="fa-solid fa-eye"></i>

        </button>

        <small class="error-message" id="confirmPasswordError"></small>

    </div>
</div>
<button
    type="submit"
    class="btn btn-primary-custom w-100 mt-4">
    Create Account
</button>
<div class="register-link">
    Already have an account?
    <a href="login.php">
        Login
    </a>
</div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php
include('includes/footer.php');
?>