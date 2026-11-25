<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Forbidden");
}

require "db.php";

$submissionId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$submissionId || $submissionId < 1) {
    http_response_code(400);
    exit("Invalid submission.");
}

$stmt = $conn->prepare("SELECT image_filename, image_mime FROM proof_submissions WHERE id = ?");
$stmt->bind_param("i", $submissionId);
$stmt->execute();
$submission = $stmt->get_result()->fetch_assoc();

if (!$submission || !preg_match('/\A[a-f0-9]{32}\.(?:jpg|png)\z/', $submission["image_filename"])) {
    http_response_code(404);
    exit("Image not found.");
}

$imagePath = __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR .
    "proofs" . DIRECTORY_SEPARATOR . $submission["image_filename"];
if (!is_file($imagePath)) {
    http_response_code(404);
    exit("Image not found.");
}

if (!in_array($submission["image_mime"], ["image/jpeg", "image/png"], true)) {
    http_response_code(415);
    exit("Unsupported image.");
}

header("Content-Type: " . $submission["image_mime"]);
header("Content-Length: " . filesize($imagePath));
header("Cache-Control: private, no-store");
header("X-Content-Type-Options: nosniff");
readfile($imagePath);
