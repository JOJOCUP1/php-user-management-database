<?php
session_start();
require 'autoload.php';

use App\Services\AuthService;

$authService = new AuthService();
$error       = '';
$success     = '';
$page        = $_GET['page'] ?? 'login'; // login | register

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($page === 'register') {
        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');

        if (empty($name) || empty($email) || empty($password)) {
            $error = 'All fields are required.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            $ok = $authService->register($name, $email, $password);
            if ($ok) {
                $success = 'Account created! You can now log in.';
                $page    = 'login';
            } else {
                $error = 'That email is already registered.';
            }
        }

    } else {
        // Login
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            $error = 'Please enter your email and password.';
        } else {
            $user = $authService->authenticate($email, $password);
            if ($user) {
                header('Location: index.php');
                exit;
            } else {
                $error = 'Incorrect email or password.';
            }
        }
    }
}

$loggedIn = isset($_SESSION['user_role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management – Version 2 (Database)</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            background: #fff;
            border-radius: 14px;
            padding: 44px 40px;
            box-shadow: 0 8px 40px rgba(0,0,0,.18);
            width: 100%;
            max-width: 440px;
        }

        .logo {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.5rem; margin-bottom: 20px;
        }

        h1 { font-size: 1.55rem; color: #1f2937; margin-bottom: 4px; }
        p.sub { color: #6b7280; font-size: .88rem; margin-bottom: 28px; }

        .tabs {
            display: flex; gap: 4px;
            background: #f3f4f6; border-radius: 8px;
            padding: 4px; margin-bottom: 24px;
        }
        .tabs a {
            flex: 1; text-align: center; padding: 8px;
            border-radius: 6px; text-decoration: none;
            font-size: .88rem; color: #6b7280; transition: all .2s;
        }
        .tabs a.active { background: #fff; color: #4f46e5; font-weight: 600;
                         box-shadow: 0 1px 4px rgba(0,0,0,.1); }

        label { display: block; font-size: .82rem; font-weight: 600;
                color: #374151; margin-bottom: 5px; }

        input[type=text], input[type=email], input[type=password] {
            width: 100%; padding: 11px 13px;
            border: 1.5px solid #e5e7eb; border-radius: 8px;
            font-size: .95rem; margin-bottom: 16px;
            transition: border-color .2s;
        }
        input:focus { outline: none; border-color: #6366f1; }

        button {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff; border: none; border-radius: 8px;
            font-size: 1rem; font-weight: 600; cursor: pointer;
            transition: opacity .2s;
        }
        button:hover { opacity: .9; }

        .alert { padding: 12px 14px; border-radius: 8px;
                 margin-bottom: 18px; font-size: .88rem; }
        .error   { background: #fee2e2; color: #b91c1c; border-left: 3px solid #ef4444; }
        .success { background: #d1fae5; color: #065f46; border-left: 3px solid #10b981; }

        /* Profile page */
        .profile-header { text-align: center; padding-bottom: 24px;
                          border-bottom: 1px solid #f3f4f6; margin-bottom: 24px; }
        .avatar {
            width: 72px; height: 72px; border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: #fff; margin: 0 auto 14px;
        }
        .profile-header h2 { font-size: 1.3rem; color: #1f2937; }
        .profile-header p  { color: #6b7280; font-size: .88rem; margin-top: 4px; }

        .badge {
            display: inline-block; padding: 4px 14px;
            border-radius: 20px; font-size: .78rem; font-weight: 700;
            letter-spacing: .5px; margin-top: 10px;
        }
        .admin-badge { background: #fef3c7; color: #92400e; }
        .user-badge  { background: #dbeafe; color: #1e40af; }

        .info-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; border-bottom: 1px solid #f3f4f6;
            font-size: .88rem;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #6b7280; }
        .info-value { color: #111827; font-weight: 600; }

        .admin-panel {
            margin-top: 20px; padding: 14px;
            background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px;
            font-size: .85rem; color: #92400e;
        }
        .admin-panel strong { display: block; margin-bottom: 4px; }

        a.btn-logout {
            display: block; margin-top: 24px; padding: 12px;
            background: #fee2e2; color: #b91c1c; border-radius: 8px;
            text-align: center; text-decoration: none;
            font-weight: 600; font-size: .9rem; transition: background .2s;
        }
        a.btn-logout:hover { background: #fecaca; }

        .hint {
            margin-top: 20px; padding: 12px; background: #f9fafb;
            border-radius: 8px; font-size: .78rem; color: #9ca3af;
            text-align: center; line-height: 1.6;
        }
    </style>
</head>
<body>
<div class="card">

<?php if ($loggedIn): ?>
    <!-- ===== PROFILE / DASHBOARD ===== -->
    <div class="profile-header">
        <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></div>
        <h2><?= htmlspecialchars($_SESSION['user_name']) ?></h2>
        <p><?= htmlspecialchars($_SESSION['user_email']) ?></p>
        <?php if ($_SESSION['user_role'] === 'Admin'): ?>
            <span class="badge admin-badge">&#9733; ADMIN</span>
        <?php else: ?>
            <span class="badge user-badge">USER</span>
        <?php endif; ?>
    </div>

    <div class="info-row">
        <span class="info-label">Full Name</span>
        <span class="info-value"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
    </div>
    <div class="info-row">
        <span class="info-label">Email</span>
        <span class="info-value"><?= htmlspecialchars($_SESSION['user_email']) ?></span>
    </div>
    <div class="info-row">
        <span class="info-label">Role</span>
        <span class="info-value"><?= htmlspecialchars($_SESSION['user_role']) ?></span>
    </div>
    <div class="info-row">
        <span class="info-label">User ID</span>
        <span class="info-value">#<?= htmlspecialchars($_SESSION['user_id']) ?></span>
    </div>

    <?php if ($_SESSION['user_role'] === 'Admin'): ?>
    <div class="admin-panel">
        <strong>&#9888; Admin Panel</strong>
        You have elevated permissions. You can manage registered users,
        change roles, and view all activity logs.
    </div>
    <?php endif; ?>

    <a class="btn-logout" href="index.php?action=logout">&#8594; Log Out</a>

<?php else: ?>
    <!-- ===== LOGIN / REGISTER ===== -->
    <div class="logo">&#128100;</div>
    <h1><?= $page === 'register' ? 'Create Account' : 'Welcome Back' ?></h1>
    <p class="sub">Version 2 &mdash; MySQL Database</p>

    <div class="tabs">
        <a href="index.php?page=login"    class="<?= $page === 'login'    ? 'active' : '' ?>">Login</a>
        <a href="index.php?page=register" class="<?= $page === 'register' ? 'active' : '' ?>">Register</a>
    </div>

    <?php if ($error):   echo "<div class='alert error'>$error</div>";   endif; ?>
    <?php if ($success): echo "<div class='alert success'>$success</div>"; endif; ?>

    <?php if ($page === 'register'): ?>
        <form method="POST" action="index.php?page=register">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="John Smith"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="john@example.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Min. 6 characters" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm" placeholder="Repeat password" required>

            <button type="submit">Create Account</button>
        </form>

    <?php else: ?>
        <form method="POST" action="index.php?page=login">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="you@example.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <button type="submit">Sign In</button>
        </form>

        <div class="hint">
            Seeded test accounts (run database.sql first):<br>
            Admin &rarr; alice@example.com / admin123<br>
            User &nbsp;&rarr; bob@example.com / user123
        </div>
    <?php endif; ?>

<?php endif; ?>
</div>
</body>
</html>
