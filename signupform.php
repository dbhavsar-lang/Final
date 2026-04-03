<?php 
    $title = "Signup Form";
    require_once './includes/header.php';

    if ($isLoggedIn) {
        header('Location: labsolutions.php');
        exit;
    }

    $error = '';
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 'mismatch') $error = 'Passwords do not match. Please try again.';
        if ($_GET['error'] == 'exists')   $error = 'That email or username is already registered.';
        if ($_GET['error'] == 'db')       $error = 'A database error occurred. Please try again.';
    }
?>

<div class="w-75 mx-auto mt-5">

    <h2 class="mb-4">Create an Account</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="row g-3" method="POST" action="signup.php">
        <div class="col-md-6">
            <label for="inputFirstName" class="form-label">First Name</label>
            <input type="text" class="form-control" id="inputFirstName" name="first_name" required>
        </div> 
        <div class="col-md-6">
            <label for="inputLastName" class="form-label">Last Name</label>
            <input type="text" class="form-control" id="inputLastName" name="last_name" required> 
        </div>
        <div class="col-md-6">
            <label for="inputUsername" class="form-label">Username</label>
            <input type="text" class="form-control" id="inputUsername" name="username" required>
        </div>   
        <div class="col-md-6">
            <label for="inputEmail4" class="form-label">Email</label>
            <input type="email" class="form-control" id="inputEmail4" name="email" required>
        </div>
        <div class="col-md-6">
            <label for="inputPassword4" class="form-label">Password</label>
            <input type="password" class="form-control" id="inputPassword4" name="password" required>
        </div>
        <div class="col-md-6">
            <label for="inputConfirmPassword" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="inputConfirmPassword" name="confirm_password" required>
            <div id="password-match-msg" class="form-text"></div>
        </div>
        <div class="col-10">
            <label for="inputAddress" class="form-label">Address</label>
            <input type="text" class="form-control" id="inputAddress" name="address">
        </div>
        <div class="col-md-4">
            <label for="inputCity" class="form-label">City</label>
            <input type="text" class="form-control" id="inputCity" name="city">
        </div>
        <div class="col-md-4">
            <label for="inputState" class="form-label">Province</label>
            <select id="inputState" class="form-select" name="province">
                <option selected>Choose...</option>
                <option>Alberta</option>
                <option>British Columbia</option>
                <option>Manitoba</option>
                <option>New Brunswick</option>
                <option>Newfoundland and Labrador</option>
                <option>Northwest Territories</option>
                <option>Nova Scotia</option>
                <option>Nunavut</option>
                <option>Ontario</option>
                <option>Prince Edward Island</option>
                <option>Quebec</option>
                <option>Saskatchewan</option>
                <option>Yukon</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="inputZip" class="form-label">Postal Code</label>
            <input type="text" class="form-control" id="inputZip" name="postalcode">
        </div>
        <div class="col-12">
            <button type="submit" id="signup-btn" class="btn btn-primary" disabled>Sign Up</button>
            <a href="loginform.php" class="btn btn-outline-secondary ms-2">Already have an account?</a>
        </div>
    </form>
</div>

<script src="js/passwordcheck.js"></script>
<?php require_once './includes/footer.php'; ?>
