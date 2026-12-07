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

$user_id = filter_var(
    $data["user_id"] ?? null,
    FILTER_VALIDATE_INT
);
$title = trim($data["title"] ?? "");
$content = trim($data["content"] ?? "");
$category = trim($data["category"] ?? "General");

// Validate fields
if (!$user_id || $user_id <= 0 || $title === "" || $content === "") {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Valid user ID, title and content are required."
    ]);
    exit;
}

// Check whether user exists
$sql = "SELECT id FROM users WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 0) {
    http_response_code(404);
    echo json_encode([
        "status" => false,
        "message" => "User not found."
    ]);
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    exit;
}

mysqli_stmt_close($stmt);

// Insert note
$sql = "INSERT INTO notes (user_id, title, content, category)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "isss",
    $user_id,
    $title,
    $content,
    $category
);

if (mysqli_stmt_execute($stmt)) {
    http_response_code(201);

    echo json_encode([
        "status" => true,
        "message" => "Note created successfully.",
        "note_id" => mysqli_insert_id($con)
    ]);
} else {
    http_response_code(500);

    echo json_encode([
        "status" => false,
        "message" => "Failed to create note."
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>
