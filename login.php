<?php
session_start();
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM employees WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: index.php");
        exit;

    } else {
        $errors[] = "Invalid email or password";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login - Xclusive IT</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f1f4f9;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .login-card {
        background: #fff;
        border-radius: 12px;
        padding: 35px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .login-title {
        font-weight: 600;
        font-size: 25px;
        margin-bottom: 10px;
        text-align: center;
    }
</style>
</head>

<body>

<div class="login-card">

    <h2 class="login-title">Xclusive IT Login</h2>

    <?php if(!empty($_GET['registered'])): ?>
        <div class="alert alert-success text-center">Registration successful. Please login.</div>
    <?php endif; ?>

    <?php if($errors): ?>
        <div class="alert alert-danger text-center"><?= implode('<br>', $errors) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter password" required>
        </div>

        <button class="btn btn-primary w-100 btn-lg mt-2">Login</button>

        <div class="text-center mt-3">
            <a href="register.php">Create an account</a>
        </div>

    </form>
</div>

</body>
</html>
