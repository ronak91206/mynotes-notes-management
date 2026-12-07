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

$note_id = filter_var(
    $data["note_id"] ?? null,
    FILTER_VALIDATE_INT
);

$user_id = filter_var(
    $data["user_id"] ?? null,
    FILTER_VALIDATE_INT
);

$title = trim($data["title"] ?? "");
$content = trim($data["content"] ?? "");
$category = trim($data["category"] ?? "General");

// Validate fields
if (!$note_id || $note_id <= 0 || !$user_id || $user_id <= 0 ||
    $title === "" || $content === "") {

    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Valid note ID, user ID, title and content are required."
    ]);
    exit;
}

// Update only the selected user's note
$sql = "UPDATE notes
        SET title = ?, content = ?, category = ?
        WHERE id = ? AND user_id = ?";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssii",
    $title,
    $content,
    $category,
    $note_id,
    $user_id
);

if (mysqli_stmt_execute($stmt)) {

    // Check whether the note exists
    $check_sql = "SELECT id FROM notes WHERE id = ? AND user_id = ?";
    $check_stmt = mysqli_prepare($con, $check_sql);

    mysqli_stmt_bind_param($check_stmt, "ii", $note_id, $user_id);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);

    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        echo json_encode([
            "status" => true,
            "message" => "Note updated successfully."
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            "status" => false,
            "message" => "Note not found."
        ]);
    }

    mysqli_stmt_close($check_stmt);

} else {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Failed to update note."
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>
