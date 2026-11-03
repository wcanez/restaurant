<?php
header('Content-Type: application/json');
require_once 'db.php';

$response = ["success" => false, "message" => ""];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $phone = $_POST["phone"] ?? "";
    $guests = $_POST["guests"] ?? 0;
    $date = $_POST["date"] ?? "";
    $message = $_POST["message"] ?? "";

    // Simple validation check
    if (empty($name) || empty($email) || empty($phone) || empty($date)) {
        $response["message"] = "Please fill all required fields.";
    } else {
        // Use the $conn variable from db.php
        $stmt = mysqli_prepare($conn, "INSERT INTO reservations (name, email, phone, guests, date, message) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt) {
            // phone might contain spaces or dashes, treating as string 's' for binding
            mysqli_stmt_bind_param($stmt, "sssiss", $name, $email, $phone, $guests, $date, $message);

            if (mysqli_stmt_execute($stmt)) {
                $response["success"] = true;
                $response["message"] = "Reservation added successfully!";
            } else {
                $response["message"] = "Database error: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $response["message"] = "Prepare failed: " . mysqli_error($conn);
        }
    }
} else {
    $response["message"] = "Invalid request method.";
}

echo json_encode($response);

// Close connection
mysqli_close($conn);
?>