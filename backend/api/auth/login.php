<?php
header("Content-Type: application/json");

require_once "../../config/database.php";

// Only POST requests allowed
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => false,
        "message" => "Only POST method is allowed."
    ]);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

// Validate fields
if ($email === "" || $password === "") {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Email and password are required."
    ]);
    exit;
}

// Find user
$sql = "SELECT id, name, email, password_hash FROM users WHERE email = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id, $name, $user_email, $password_hash);

if (mysqli_stmt_fetch($stmt)) {

    // Verify password
    if (password_verify($password, $password_hash)) {
        http_response_code(200);

        echo json_encode([
            "status" => true,
            "message" => "Login successful.",
            "user" => [
                "id" => $id,
                "name" => $name,
                "email" => $user_email
            ]
        ]);

    } else {
        http_response_code(401);
        echo json_encode([
            "status" => false,
            "message" => "Invalid email or password."
        ]);
    }

} else {
    http_response_code(401);
    echo json_encode([
        "status" => false,
        "message" => "Invalid email or password."
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>
