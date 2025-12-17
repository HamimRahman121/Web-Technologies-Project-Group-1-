<?php
session_start();

// --- MOCK DATABASE (For Testing Purposes) ---
// In a real project, you would query a MySQL database here.
$admins = [
    "admin@test.com" => "1234"
];

$doctors = [
    "doctor@test.com" => "1234"
];

$patients = [
    "patient@test.com" => "1234"
];

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
  
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $login_successful = false;

        if ($role === 'admin') {
            if (isset($admins[$email]) && $admins[$email] === $password) {
                $_SESSION['user_role'] = 'admin';
                $_SESSION['email'] = $email;
                header("Location: admin_dashboard.html"); 
                exit();
            }
        } 
        elseif ($role === 'doctor') {
            if (isset($doctors[$email]) && $doctors[$email] === $password) {
                $_SESSION['user_role'] = 'doctor';
                $_SESSION['email'] = $email;
                header("Location: doctor-dashboard.html"); 
                exit();
            }
        } 
        elseif ($role === 'patient') {
            if (isset($patients[$email]) && $patients[$email] === $password) {
                $_SESSION['user_role'] = 'patient';
                $_SESSION['email'] = $email;
                header("Location: patient-dashboard.html"); // Redirect to Patient Page
                exit();
            }
        }

       
        $error = "Invalid Email or Password for $role role.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Login</title>
    <link rel="stylesheet" href="login.css">
    <style>
        .error-msg {
            color: #e74c3c;
            background-color: #fadbd8;
            border: 1px solid #e74c3c;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="bg-login">

    <div class="login-container">
        
        <div id="login-box" class="form-box">
            <h2>Welcome Back</h2>
            <p class="subtitle">Please login to your account</p>

            <?php if(!empty($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                
                <div class="input-group">
                    <label>Select Role</label>
                    <select id="loginRole" name="role">
                        <option value="admin">Admin</option>
                        <option value="doctor">Doctor</option>
                        <option value="patient">Patient</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn-submit">Login</button>
            </form>

            <p class="switch-text">
                Don't have an account? <a href="#" onclick="showSignup()">Sign up here</a>
            </p>
        </div>

        <div id="signup-box" class="form-box hidden">
            <h2>Create Account</h2>
            <p class="subtitle">Join our clinic management system</p>

            <form onsubmit="handleSignup(event)">
                <div class="input-group">
                    <label>I am a...</label>
                    <select id="signupRole">
                        <option value="patient">Patient</option>
                        <option value="doctor">Doctor</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" placeholder="John Doe" required>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" placeholder="john@example.com" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" placeholder="Create a password" required>
                </div>

                <button type="submit" class="btn-submit">Sign Up</button>
            </form>

            <p class="switch-text">
                Already have an account? <a href="#" onclick="showLogin()">Login here</a>
            </p>
        </div>

    </div>

    <script src="login.js"></script>
</body>
</html>