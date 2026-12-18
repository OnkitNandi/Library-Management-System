<?php
include 'config/db.php';
session_start();
$errorMessage = "";
$successMessage = "";
$openSignup = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($_POST["form_type"] == "signup") {
        $fullname = trim($_POST["fullname"]);
        $username = trim($_POST["username"]);
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirm_password"];
        $role = $_POST["role"];
        $rolePasswordEntered = $_POST["role_password"];

        // Role passwords (hardcoded)
        $rolePasswords = [
            "admin" => "ADMIN",
            "teacher" => "TEACHER",
            "student" => "STUDENT"
        ];

        // 1. Check if passwords match
        if ($password !== $confirmPassword) {
            $errorMessage = "❌ Passwords do not match.";
            $openSignup = true;
        }
        // 2. Check role validity
        elseif (!isset($rolePasswords[$role])) {
            $errorMessage = "❌ Invalid role selected.";
            $openSignup = true;
        }
        // 3. Check role password
        elseif ($rolePasswordEntered !== $rolePasswords[$role]) {
            $errorMessage = "❌ Role name incorrect.";
            $openSignup = true;
        } else {
            // Check if username already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $errorMessage = "⚠️ Username already taken.";
                $openSignup = true;
            } else {
                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insert user
                $stmt = $conn->prepare("INSERT INTO users (fullname, username, password, role) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $fullname, $username, $hashedPassword, $role);

                if ($stmt->execute()) {
                    $successMessage = "✅ Signup successful! Please login.";
                    $openSignup = false;
                } else {
                    $errorMessage = "❌ Error: " . $conn->error;
                    $openSignup = true;
                }
            }
            $stmt->close();
        }
    } elseif ($_POST["form_type"] == "login") {
        $username = trim($_POST["username"]);
        $password = $_POST["password"];

        $stmt = $conn->prepare("SELECT id, fullname, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $id = $fullname = $hashedPassword = $role = null;
            $stmt->bind_result($id, $fullname, $hashedPassword, $role);
            $stmt->fetch();

            if ($hashedPassword !== null && password_verify($password, $hashedPassword)) {
                $_SESSION['user'] = [
                    'id' => $id,
                    'fullname' => $fullname,
                    'username' => $username,
                    'role' => $role
                ];

                $successMessage = "✅ Login successful! Welcome $fullname.";
                // Redirect to dashboard after login
                if ($role === 'admin') {
                    header("Location: admin/dashboard.php");
                    exit();
                } else {
                    header("Location: user/dashboard.php");
                    exit();
                }
            } else {
                $errorMessage = "❌ Invalid password.";
            }
        } else {
            $errorMessage = "❌ Username not found.";
        }
        $stmt->close();
        $openSignup = false;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login || Signup</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="assets/css/login_style.css">
</head>

<body>
    <div class="container" id="container">
        <div class="form-container sign-up-container">
            <form method="post">
                <input type="hidden" name="form_type" value="signup" />
                <h1>Create Account</h1>
                <input type="text" name="fullname" placeholder="Full Name" required />
                <input type="text" name="username" placeholder="Username" required />
                <div style="position: relative; width: 100%; margin-bottom: 5px;">
                    <input type="password" name="password" placeholder="Password" required id="signup_password" style="width: 100%; padding-right: 60px;" />
                    <span onclick="togglePassword('signup_password', this)"
                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
               cursor: pointer; color: #000000ff; user-select: none; font-weight: bold; font-size:large; ">
                        Show
                    </span>
                </div>

                <div style="position: relative; width: 100%; margin-bottom: 5px;">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required id="signup_confirm_password" style="width: 100%; padding-right: 60px;" />
                    <span onclick="togglePassword('signup_confirm_password', this)"
                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
               cursor: pointer; color: #000000ff; user-select: none; font-weight: bold; font-size:large; ">
                        Show
                    </span>
                </div>

                <select name="role" id="role" onchange="handleRoleChange()" required>
                    <option value="">Select Role</option>
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                    <option value="admin">Admin</option>
                </select>
                <input type="hidden" id="role_password" name="role_password" />
                <button>Create Account</button>
            </form>
        </div>

        <div class="form-container sign-in-container">
            <form method="post">
                <input type="hidden" name="form_type" value="login" />
                <h1>Login</h1>
                <input type="text" name="username" placeholder="Username" required />
                <div style="position: relative; width: 100%; margin-bottom: 10px;">
                    <input type="password" name="password" placeholder="Password" required id="login_password" style="width: 100%; padding-right: 60px;" />
                    <span onclick="togglePassword('login_password', this)"
                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
               cursor: pointer; color: #000000ff; user-select: none; font-weight: bold; font-size:large;">
                        Show
                    </span>
                </div>

                <a href="#" id="needHelp">Need help?</a>
                <button>Proceed</button>
            </form>
        </div>

        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Hello, User!</h1>
                    <p>Enter your details and start your journey with us</p>
                    <button class="ghost" id="signIn"><span>Login</span></button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Welcome Back!</h1>
                    <p>To stay connected, login with your personal info</p>
                    <button class="ghost" id="signUp"><span>Sign Up</span></button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const authConfig = {
            openSignup: <?= json_encode($openSignup) ?>,
            errorMessage: <?= json_encode($errorMessage) ?>,
            successMessage: <?= json_encode($successMessage) ?>
        };
    </script>
    <script src="assets/js/login_main.js"></script>
</body>
</body>

</html>