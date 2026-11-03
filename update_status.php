<?php
session_start();
require_once 'db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST['reservation_id']);

    // Checked = Attended, unchecked = Pending
    $status = isset($_POST['status']) ? 'Attended' : 'Pending';

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE reservations SET status = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "si", $status, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error updating status: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>