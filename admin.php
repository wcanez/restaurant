
<?php
require_once 'db.php';

$username = "admin";
$password = "Admin@12345";

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Check whether admin already exists
$check = mysqli_prepare($conn, "SELECT id FROM admins WHERE username = ?");
mysqli_stmt_bind_param($check, "s", $username);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {
    echo "Admin account already exists!";
} else {
    $stmt = mysqli_prepare($conn, 
        "INSERT INTO admins (username, password) VALUES (?, ?)");

    mysqli_stmt_bind_param($stmt, "ss", $username, $hashedPassword);

    if (mysqli_stmt_execute($stmt)) {
        echo "Admin account created successfully!";
    } else {
        echo "Error creating admin account.";
    }

    mysqli_stmt_close($stmt);
}

mysqli_stmt_close($check);
mysqli_close($conn);
?>
