<?php 
    $title = "Login Form";
    require_once './includes/header.php';

    if ($isLoggedIn) {
        header('Location: labsolutions.php');
        exit;
    }

    $error = '';
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 'invalid')  $error = 'Incorrect email or password. Please try again.';
        if ($_GET['error'] == 'notfound') $error = 'No account found with that email address.';
    }
?>

<div class="w-75 mx-auto mt-5">

    <h2 class="mb-4">Login</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="row g-3" method="POST" action="login.php">
      <div class="row mb-4">
        <label for="inputEmail3" class="form-label">Email</label>
        <div class="col-md-4">
          <input type="email" class="form-control" id="inputEmail3" name="email" required autofocus>
        </div>
      </div>
      <div class="row mb-4">
        <label for="inputPassword3" class="form-label">Password</label>
        <div class="col-md-4">
          <input type="password" class="form-control" id="inputPassword3" name="password" required>
        </div>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-primary">Sign in</button>
      </div>
    </form>

</div>

<?php require_once './includes/footer.php'; ?>
