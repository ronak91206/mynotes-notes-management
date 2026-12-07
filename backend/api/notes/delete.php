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

// Validate fields
if (!$note_id || $note_id <= 0 || !$user_id || $user_id <= 0) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Valid note ID and user ID are required."
    ]);
    exit;
}

// Delete only the selected user's note
$sql = "DELETE FROM notes WHERE id = ? AND user_id = ?";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $note_id,
    $user_id
);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode([
            "status" => true,
            "message" => "Note deleted successfully."
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            "status" => false,
            "message" => "Note not found."
        ]);
    }

} else {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Failed to delete note."
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>
