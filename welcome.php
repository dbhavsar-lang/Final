<?php
$title = "Welcome";
require_once './includes/header.php';

if (!$isLoggedIn) {
    header('Location: loginform.php');
    exit;
}
?>

<div class="w-75 mx-auto mt-5 text-center">
    <h1 style="color: red;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    <p class="lead mt-3">You have successfully logged in.</p>
    <div class="mt-4 d-flex justify-content-center gap-3">
        <a href="labsolutions.php" class="btn btn-dark">Go to Lab Solutions</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
    </div>
</div>

<?php require_once './includes/footer.php'; ?>
