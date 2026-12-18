
<?php
require_once "config.php";

header("Content-Type: application/json; charset=UTF-8");

// Send JSON response
function sendResponse($success, $message, $data = []) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

// Check user login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    sendResponse(false, "Please login first.");
}

// Check admin access safely
if (($_SESSION['email'] ?? '') == "admin@gmail.com") {
    http_response_code(403);
    sendResponse(false, "Admin cannot access user API.");
}

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

// GET: Display complaints
if ($method == "GET") {

    $stmt = $conn->prepare(
        "SELECT id, complaint_id, category, description, status
         FROM complaints
         WHERE user_id = ?
         ORDER BY id DESC"
    );

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    $complaints = [];

    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }

    sendResponse(
        true,
        "Complaints fetched successfully.",
        $complaints
    );
}

// POST: Submit new complaint
elseif ($method == "POST") {

    $input = json_decode(file_get_contents("php://input"), true);

    if (!is_array($input)) {
        http_response_code(400);
        sendResponse(false, "Invalid JSON data.");
    }

    $category = trim($input['category'] ?? '');
    $description = trim($input['description'] ?? '');

    $allowed = [
        "Electricity",
        "Water",
        "Road",
        "Cleanliness",
        "Other"
    ];

    if (!in_array($category, $allowed) ||
        strlen($description) < 5) {

        http_response_code(400);
        sendResponse(false, "Please enter valid complaint details.");
    }

    $complaintID = "CMP" . date("YmdHis") . rand(100, 999);

    $stmt = $conn->prepare(
        "INSERT INTO complaints
        (complaint_id, user_id, category, description, status)
        VALUES (?, ?, ?, ?, 'Pending')"
    );

    $stmt->bind_param(
        "siss",
        $complaintID,
        $user_id,
        $category,
        $description
    );

    if ($stmt->execute()) {

        http_response_code(201);

        sendResponse(
            true,
            "Complaint submitted successfully.",
            [
                "complaint_id" => $complaintID
            ]
        );

    } else {

        http_response_code(500);
        sendResponse(false, "Complaint submission failed.");
    }
}

// Other HTTP methods
else {

    http_response_code(405);
    sendResponse(false, "Method not allowed.");
}
?>
