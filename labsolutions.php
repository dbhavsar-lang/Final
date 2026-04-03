<?php 
    $title = "Lab Solutions";
    require_once './includes/header.php';

    if (!$isLoggedIn) {
        header('Location: loginform.php');
        exit;
    }
?>

    <h1 style="color: red; text-align: center;">Lab Solutions</h1>
    <p class="text-center text-muted">Members only area. Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>

<?php require_once './includes/footer.php'; ?>
