
<?php
session_start();

// Redirect to dashboard if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Get login error message
$loginError = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Subhiksham</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-page">
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav w-100 align-items-center justify-content-between">
                    <div class="d-flex flex-column flex-lg-row align-items-center">
                        <li class="nav-item"><a class="nav-link" href="#about">Our Story</a></li>
                        <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                    </div>

                    <a class="navbar-brand order-1 order-lg-2" href="#">
                        <div class="brand-logo">
                            <div class="logo-icon">
                                <svg width="50" height="30" viewBox="0 0 50 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M25 28V10M25 28L15 12M25 28L35 12M25 28L7 18M25 28L43 18M25 28L2 25M25 28L48 25"
                                        stroke="#C39D63" stroke-width="1.2" stroke-linecap="round" />
                                    <path d="M25 28L10 14M25 28L40 14M25 28L4 21M25 28L46 21" stroke="#C39D63"
                                        stroke-width="0.8" opacity="0.6" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div class="logo-text">
                                <span class="logo-year">20</span>
                                <span class="logo-name">SUBHIKSHAM <br>The Tiffin Club</span>
                                <span class="logo-year">26</span>
                            </div>
                        </div>
                    </a>

                    <div class="d-flex flex-column flex-lg-row align-items-center order-2 order-lg-3">
                        <li class="nav-item">
                            <a href="login.php" class="btn btn-gold ms-lg-4 mt-3 mt-lg-0"> Login </a>
                        </li>
                    </div>
                </ul>
            </div>
        </div>
    </nav>

        <!-- Error Message -->
        <?php if (!empty($loginError)) { ?>
            <div class="alert alert-danger text-center" role="alert">
                <?php echo htmlspecialchars($loginError); ?>
            </div>
        <?php } ?>

        <!-- Login Form -->
        <form action="login_process.php" method="POST">

            <div class="login-page">
    <div class="login-card">

        <h2 class="login-title">Welcome Back</h2>

        <form action="login_process.php" method="POST">

            <div class="mb-4">
                <label class="form-label">Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Enter your username"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter your password"
                       required>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

        </form>

        <div class="login-footer">
            <a href="index.html">Back to Home</a>
        </div>

         </div>

    </div>

</body>
</html>
