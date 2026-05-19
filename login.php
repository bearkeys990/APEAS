<?php
require_once 'config.php';

// If already logged in, redirect to home page
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Regenerate session ID to prevent fixation
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: home.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | APEAS 2026</title>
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

        .login-container {
            max-width: 480px;
            width: 100%;
            background: white;
            border-radius: 48px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        .login-header {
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
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .login-header h1 {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .login-header p {
            font-size: 0.95rem;
            opacity: 0.85;
            margin-top: 8px;
        }

        .login-form {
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

        .btn-login {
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
        .btn-login:hover {
            background: #7f1a1a;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(153,27,27,0.25);
        }

        .register-link {
            text-align: center;
            margin-top: 28px;
            font-size: 0.9rem;
            color: #475569;
        }
        .register-link a {
            color: #991b1b;
            text-decoration: none;
            font-weight: 600;
        }
        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 560px) {
            .login-form {
                padding: 24px 24px 32px;
            }
            .login-header {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-header">
        <div class="logo">
            <img src="https://www.tuumz.com/wp-content/uploads/2022/06/33118878_2085219685085803_3896542408518664192_n.png" 
                 alt="UB Logo"
                 onerror="this.src='https://via.placeholder.com/64?text=UB'">
        </div>
        <h1>Welcome</h1>
        <p>Sign in to access APEAS 2026</p>
    </div>

    <div class="login-form">
        <?php if ($error): ?>
            <div class="message error-message"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div class="message success-message">Registration successful! Please log in.</div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn-login">Sign In </button>
        </form>

        <div class="register-link">
            Don't have an account? <a href="register.php">Create one now</a>
        </div>
    </div>
</div>
</body>
</html>