
<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Please enter username and password.";
        header("Location: login.php");
        exit();
    }

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, username, password FROM admins WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result($stmt, $id, $db_username, $hashed_password);

    if (mysqli_stmt_fetch($stmt) && password_verify($password, $hashed_password)) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $id;
        $_SESSION['admin_username'] = $db_username;

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: dashboard.php");
        exit();

    } else {
        $_SESSION['login_error'] = "Invalid username or password.";
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: login.php");
        exit();
    }

} else {
    header("Location: login.php");
    exit();
}
?>
