<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="algomau.php" type="image/png">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'AlgoMau'; ?></title>
</head>
<body>

<header>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="algomau.php">Algoma University</a>
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Left links -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="labsolutions.php">Lab Solutions</a></li>
            </ul>
            <!-- Right buttons -->
            <div class="d-flex gap-2">
                <?php if ($isLoggedIn): ?>
                    <span class="navbar-text text-light me-2">
                        Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                <?php else: ?>
                    <a href="loginform.php" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="signupform.php" class="btn btn-primary btn-sm">Sign Up</a>
                    <a href="#" class="btn btn-outline-secondary btn-sm">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
</header>

<main class="container mt-5 pt-3">
