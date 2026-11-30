<?php
session_start();
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

if (!isset($_SESSION["user_id"])) {
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        echo json_encode([
            "points" => null,
            "ownedCursors" => [],
            "activeCursor" => null,
            "csrfToken" => null,
        ]);
        exit;
    }

    http_response_code(401);
    echo json_encode(["error" => "Please log in to manage cursors."]);
    exit;
}

$cursorCosts = [
    "fern" => 100,
    "seedling" => 150,
    "sunflower" => 200,
    "clover" => 250,
    "turtle" => 300,
    "butterfly" => 400,
];

if (!isset($_SESSION["cursor_csrf_token"])) {
    $_SESSION["cursor_csrf_token"] = bin2hex(random_bytes(32));
}

require "db.php";
$userId = (int)$_SESSION["user_id"];

function getCursorState(mysqli $conn, int $userId): array
{
    $userStmt = $conn->prepare("SELECT points, active_cursor FROM users WHERE id = ?");
    $userStmt->bind_param("i", $userId);
    $userStmt->execute();
    $user = $userStmt->get_result()->fetch_assoc();

    if (!$user) {
        http_response_code(404);
        echo json_encode(["error" => "Account not found."]);
        exit;
    }

    $cursorStmt = $conn->prepare("SELECT cursor_key FROM user_cursors WHERE user_id = ?");
    $cursorStmt->bind_param("i", $userId);
    $cursorStmt->execute();
    $ownedCursors = array_column($cursorStmt->get_result()->fetch_all(MYSQLI_ASSOC), "cursor_key");

    return [
        "points" => (int)$user["points"],
        "ownedCursors" => $ownedCursors,
        "activeCursor" => $user["active_cursor"],
        "csrfToken" => $_SESSION["cursor_csrf_token"],
    ];
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    try {
        echo json_encode(getCursorState($conn, $userId));
    } catch (mysqli_sql_exception $exception) {
        error_log("Cursor state load failed: " . $exception->getMessage());
        http_response_code(500);
        echo json_encode(["error" => "Could not load your cursor settings. Please try again."]);
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed."]);
    exit;
}

$request = json_decode(file_get_contents("php://input"), true);
if (
    !is_array($request)
    || !is_string($request["action"] ?? null)
    || !is_string($request["cursor"] ?? null)
) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid cursor request."]);
    exit;
}

$csrfToken = $request["csrfToken"] ?? "";
if (
    !is_string($csrfToken)
    || !hash_equals($_SESSION["cursor_csrf_token"], $csrfToken)
) {
    http_response_code(403);
    echo json_encode(["error" => "Your session expired. Refresh the page and try again."]);
    exit;
}

$action = $request["action"];
$cursorKey = $request["cursor"];
if (!in_array($action, ["purchase", "apply"], true) || !isset($cursorCosts[$cursorKey])) {
    http_response_code(400);
    echo json_encode(["error" => "Choose a valid cursor."]);
    exit;
}

try {
    $conn->begin_transaction();

    $userStmt = $conn->prepare("SELECT points FROM users WHERE id = ? FOR UPDATE");
    $userStmt->bind_param("i", $userId);
    $userStmt->execute();
    $user = $userStmt->get_result()->fetch_assoc();

    if (!$user) {
        $conn->rollback();
        http_response_code(404);
        echo json_encode(["error" => "Account not found."]);
        exit;
    }

    $ownedStmt = $conn->prepare(
        "SELECT cursor_key FROM user_cursors WHERE user_id = ? AND cursor_key = ?"
    );
    $ownedStmt->bind_param("is", $userId, $cursorKey);
    $ownedStmt->execute();
    $isOwned = (bool)$ownedStmt->get_result()->fetch_assoc();

    if ($action === "apply" && !$isOwned) {
        $conn->rollback();
        http_response_code(403);
        echo json_encode(["error" => "Purchase this cursor before applying it."]);
        exit;
    }

    if ($action === "purchase" && !$isOwned) {
        $cost = $cursorCosts[$cursorKey];
        if ((int)$user["points"] < $cost) {
            $conn->rollback();
            http_response_code(400);
            echo json_encode([
                "error" => "Not enough points for this cursor.",
                "points" => (int)$user["points"],
                "cost" => $cost,
            ]);
            exit;
        }

        $purchaseStmt = $conn->prepare(
            "INSERT INTO user_cursors (user_id, cursor_key) VALUES (?, ?)"
        );
        $purchaseStmt->bind_param("is", $userId, $cursorKey);
        $purchaseStmt->execute();

        $updatePointsStmt = $conn->prepare(
            "UPDATE users SET points = points - ? WHERE id = ?"
        );
        $updatePointsStmt->bind_param("ii", $cost, $userId);
        $updatePointsStmt->execute();
    }

    $activateStmt = $conn->prepare("UPDATE users SET active_cursor = ? WHERE id = ?");
    $activateStmt->bind_param("si", $cursorKey, $userId);
    $activateStmt->execute();
    $conn->commit();

    echo json_encode(["success" => true] + getCursorState($conn, $userId));
} catch (mysqli_sql_exception $exception) {
    $conn->rollback();
    error_log("Cursor update failed: " . $exception->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Could not update your cursor. Please try again."]);
}
