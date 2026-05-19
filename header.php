<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// If user not logged in, redirect to login (except for login/register pages)
$allowed_pages = ['login.php', 'register.php'];
if (!isset($_SESSION['user_id']) && !in_array(basename($_SERVER['PHP_SELF']), $allowed_pages)) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APEAS 2026/2027 | <?= $page_title ?? 'UB Eligibility' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        /* ===== GLOBAL STYLES ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #0f172a; }
        .app { min-height: 100vh; display: flex; flex-direction: column; }
        .main-header {
            background: linear-gradient(135deg, #7f1a1a 0%, #991b1b 100%);
            color: white;
            padding: 20px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .logo-area { display: flex; align-items: center; gap: 16px; }
        .logo-area img { height: 50px; width: auto; border-radius: 8px; background: white; padding: 4px; }
        .logo-area h1 { font-size: 1.6rem; font-weight: 600; letter-spacing: -0.3px; }
        .user-area { background: rgba(255,255,255,0.15); padding: 8px 18px; border-radius: 40px; backdrop-filter: blur(4px); }
        .user-area a { color: white; text-decoration: none; font-weight: 500; margin-left: 12px; border-left: 1px solid rgba(255,255,255,0.3); padding-left: 12px; }
        .nav-tabs {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 32px;
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }
        .nav-tab {
            padding: 16px 24px;
            font-size: 1rem;
            font-weight: 600;
            background: none;
            border: none;
            cursor: pointer;
            color: #475569;
            transition: 0.2s;
            border-bottom: 3px solid transparent;
            text-decoration: none;
            display: inline-block;
            flex: 1;
            text-align: center;
        }
        .nav-tab.active {
            color: #991b1b;
            border-bottom-color: #991b1b;
        }
        .nav-tab:hover:not(.active) {
            color: #1e293b;
            background: #f1f5f9;
        }
        .main-content { flex: 1; padding: 32px; background: #f8fafc; }
        .step-card {
            background: white;
            border-radius: 32px;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
            padding: 32px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }
        .grade-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin: 32px 0; }
        .gi { background: #f9f9ff; border-radius: 20px; padding: 16px; border: 1px solid #e2e8f0; }
        .btn { padding: 12px 28px; font-size: 1rem; font-weight: 600; border-radius: 40px; border: none; cursor: pointer; background: white; color: #1e293b; border: 1px solid #cbd5e1; }
        .btn-primary { background: #991b1b; color: white; border: none; box-shadow: 0 4px 8px rgba(153,27,27,0.2); }
        .btn-primary:hover { background: #7f1a1a; transform: translateY(-2px); }
        .btn-outline { background: transparent; border: 1px solid #991b1b; color: #991b1b; }
        .button-group { display: flex; gap: 16px; justify-content: flex-end; margin-top: 32px; }
        .prog-detail-box { background: #fffbeb; border-left: 6px solid #d97706; padding: 20px; border-radius: 20px; margin: 24px 0; }
        .browse-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; margin-top: 24px; }
        .prog-card { background: white; border-radius: 24px; padding: 20px; border: 1px solid #e2e8f0; cursor: pointer; transition: 0.2s; }
        .prog-card:hover { border-color: #991b1b; transform: translateY(-4px); }
        .badge { background: #fef2f2; display: inline-block; padding: 4px 12px; border-radius: 30px; font-size: 0.8rem; margin-right: 6px; margin-top: 8px; }
        @media (max-width: 768px) { .main-content { padding: 16px; } .step-card { padding: 24px; } .nav-tabs { padding: 0 16px; } .nav-tab { padding: 12px 16px; } }
    </style>
</head>
<body>
<div class="app">
    <div class="main-header">
        <div class="logo-area">
            <img src="https://www.tuumz.com/wp-content/uploads/2022/06/33118878_2085219685085803_3896542408518664192_n.png" alt="UB Logo" onerror="this.src='https://via.placeholder.com/50?text=UB'">
            <h1> APEAS 2026</h1>
        </div>
        <div class="user-area">
            👋 <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="nav-tabs">
        <a href="home.php" class="nav-tab <?= basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : '' ?>">Home</a>
        <a href="browse.php" class="nav-tab <?= basename($_SERVER['PHP_SELF']) == 'browse.php' ? 'active' : '' ?>">Browse Programmes</a>
        <a href="check.php" class="nav-tab <?= basename($_SERVER['PHP_SELF']) == 'check.php' ? 'active' : '' ?>">Check Eligibility</a>
        <a href="scale.php" class="nav-tab <?= basename($_SERVER['PHP_SELF']) == 'scale.php' ? 'active' : '' ?>">Point Scale</a>
        <a href="results.php" class="nav-tab <?= basename($_SERVER['PHP_SELF']) == 'results.php' ? 'active' : '' ?>">My Results</a>
    </div>
    <div class="main-content">