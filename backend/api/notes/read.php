<?php
header("Content-Type: application/json");

require_once "../../config/database.php";

// Only GET requests allowed
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode([
        "status" => false,
        "message" => "Only GET method is allowed."
    ]);
    exit;
}

// Get user ID from URL
$user_id = filter_var(
    $_GET["user_id"] ?? null,
    FILTER_VALIDATE_INT
);

// Validate user ID
if (!$user_id || $user_id <= 0) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Valid user ID is required."
    ]);
    exit;
}

// Fetch user's notes
$sql = "SELECT id, title, content, category,
        created_at, updated_at
        FROM notes
        WHERE user_id = ?
        ORDER BY created_at DESC";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $id,
    $title,
    $content,
    $category,
    $created_at,
    $updated_at
);

$notes = [];

while (mysqli_stmt_fetch($stmt)) {
    $notes[] = [
        "id" => $id,
        "title" => $title,
        "content" => $content,
        "category" => $category,
        "created_at" => $created_at,
        "updated_at" => $updated_at
    ];
}

http_response_code(200);

echo json_encode([
    "status" => true,
    "message" => "Notes fetched successfully.",
    "total_notes" => count($notes),
    "notes" => $notes
]);

mysqli_stmt_close($stmt);
mysqli_close($con);
?>
