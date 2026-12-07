<?php
declare(strict_types=1);

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/auth.php';

if (is_authenticated()) {
    header('Location: display.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $statement = $conn->pdo()->prepare('SELECT id, username, password FROM users WHERE username = ?');
    $statement->execute([$username]);
    $user = $statement->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: display.php');
        exit();
    }
    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo sign-in – PC Management System (student project)</title>
    <meta name="description" content="Sign-in for the portfolio demo of the PC Management System, a student project by Cherinet Habtamu. Not an official Haramaya University service.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body class="bg-dark">
    <?php include __DIR__ . '/demo_notice.php'; ?>
    <main class="container py-5 d-flex align-items-center justify-content-center" style="min-height: 90vh;">
        <div class="card shadow p-4" style="max-width: 460px; width: 100%;">
            <h1 class="h4 mb-1 text-center">PC Management System</h1>
            <p class="text-center text-muted mb-4">Sign in to the demo of the gate-staff dashboard</p>
            <p class="small text-muted">
                This is the staff view of a laptop gate-check system I built as a student project.
                Accounts are created by the system administrator; there is no public sign-up.
            </p>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="post">
                <label class="form-label" for="username">Demo username</label>
                <input class="form-control mb-3" id="username" name="username" type="text" autocomplete="username" required autofocus>
                <label class="form-label" for="password">Demo password</label>
                <input class="form-control mb-4" id="password" name="password" type="password" autocomplete="current-password" required>
                <button class="btn btn-primary w-100" type="submit">Sign in to demo</button>
            </form>
            <div class="d-flex justify-content-between mt-3 small">
                <a href="home.php">About this project</a>
                <a href="https://cherinet.me" rel="author">Developer: Cherinet Habtamu</a>
            </div>
        </div>
    </main>
</body>
</html>
