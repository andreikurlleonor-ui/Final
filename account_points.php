<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please log in to view your points."]);
    exit;
}

require "db.php";

$userId = (int)$_SESSION["user_id"];
$stmt = $conn->prepare("SELECT points FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    http_response_code(404);
    echo json_encode(["error" => "Account not found."]);
    exit;
}

echo json_encode(["points" => (int)$user["points"]]);
