<?php
require_once 'config.php';
// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | APEAS 2026</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        /* Main card container */
        .register-container {
            max-width: 520px;
            width: 100%;
            background: white;
            border-radius: 48px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            transition: transform 0.2s;
        }

        /* Header with UB branding */
        .register-header {
            background: linear-gradient(135deg, #7f1a1a 0%, #991b1b 100%);
            padding: 32px 32px 24px;
            text-align: center;
            color: white;
        }
        .logo {
            display: flex;
            justify-content: center;
            margin-bottom: 16px;
        }
        .logo img {
            height: 64px;
            width: auto;
            border-radius: 16px;
            background: white;
            padding: 6px;
        }
        .register-header h1 {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .register-header p {
            font-size: 0.95rem;
            opacity: 0.85;
            margin-top: 8px;
        }

        /* Form area */
        .register-form {
            padding: 32px 40px 40px;
        }
        .input-group {
            margin-bottom: 24px;
        }
        .input-group label {
            display: block;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 8px;
            color: #1e293b;
        }
        .input-group input {
            width: 100%;
            padding: 14px 18px;
            font-size: 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 28px;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
            background: #fefefe;
        }
        .input-group input:focus {
            outline: none;
            border-color: #991b1b;
            box-shadow: 0 0 0 3px rgba(153,27,27,0.15);
        }

        /* Error / success messages */
        .message {
            padding: 14px 18px;
            border-radius: 32px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
        }
        .error-message {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #991b1b;
        }
        .success-message {
            background: #f0fdf4;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        /* Buttons */
        .btn-register {
            width: 100%;
            background: #991b1b;
            color: white;
            border: none;
            padding: 14px;
            font-size: 1.05rem;
            font-weight: 600;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
            font-family: 'Inter', sans-serif;
            box-shadow: 0 4px 8px rgba(153,27,27,0.2);
        }
        .btn-register:hover {
            background: #7f1a1a;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(153,27,27,0.25);
        }

        .login-link {
            text-align: center;
            margin-top: 28px;
            font-size: 0.9rem;
            color: #475569;
        }
        .login-link a {
            color: #991b1b;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 560px) {
            .register-form {
                padding: 24px 24px 32px;
            }
            .register-header {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>
<div class="register-container">
    <div class="register-header">
        <div class="logo">
            <img src="https://www.tuumz.com/wp-content/uploads/2022/06/33118878_2085219685085803_3896542408518664192_n.png" 
                 alt="UB Logo"
                 onerror="this.src='https://via.placeholder.com/64?text=UB'">
        </div>
        <h1>Create Account</h1>
        <p>Automated Programme Eligibility Application System (APEAS)</p>
    </div>

    <div class="register-form">
        <?php
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // Validation
            if (empty($username) || empty($email) || empty($password)) {
                $error = 'All fields are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters long.';
            } elseif ($password !== $confirm_password) {
                $error = 'Passwords do not match.';
            } else {
                // Check if username or email already exists
                $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
                $stmt->execute([$username, $email]);
                if ($stmt->fetch()) {
                    $error = 'Username or email already taken. Please choose another.';
                } else {
                    // Hash password and insert
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
                    if ($stmt->execute([$username, $email, $hashed])) {
                        $success = 'Registration successful! You can now <a href="login.php" style="color:#166534; font-weight:600;">login here</a>.';
                        // Clear form fields (optional)
                        $_POST = [];
                    } else {
                        $error = 'Something went wrong. Please try again later.';
                    }
                }
            }
        }
        ?>

        <?php if ($error): ?>
            <div class="message error-message"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success-message"><?= $success ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="input-group">
                <label> Username</label>
                <input type="text" name="username" placeholder="e.g., john_doe" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>
            <div class="input-group">
                <label> Email Address</label>
                <input type="email" name="email" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="input-group">
                <label> Password</label>
                <input type="password" name="password" placeholder="At least 6 characters" required>
            </div>
            <div class="input-group">
                <label> Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Re-enter your password" required>
            </div>
            <button type="submit" class="btn-register">Create Account →</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Sign in here</a>
        </div>
    </div>
</div>
</body>
</html>