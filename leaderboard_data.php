<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please log in to view the leaderboard."]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed."]);
    exit;
}

require "db.php";

$allTimeResult = $conn->query(
    "SELECT id, name, points
     FROM users
     WHERE admin <> 'admin'
     ORDER BY points DESC, name ASC, id ASC"
);
$allTime = $allTimeResult->fetch_all(MYSQLI_ASSOC);

$weeklyResult = $conn->query(
    "SELECT u.id, u.name, COALESCE(SUM(p.points), 0) AS points
     FROM users u
     LEFT JOIN proof_submissions p
       ON p.user_id = u.id
      AND p.status = 'approved'
      AND p.reviewed_at >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
      AND p.reviewed_at < DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
     WHERE u.admin <> 'admin'
     GROUP BY u.id, u.name
     ORDER BY points DESC, u.name ASC, u.id ASC"
);
$weekly = $weeklyResult->fetch_all(MYSQLI_ASSOC);

foreach ([$allTime, $weekly] as &$ranking) {
    foreach ($ranking as &$user) {
        $user["id"] = (int)$user["id"];
        $user["points"] = (int)$user["points"];
    }
    unset($user);
}
unset($ranking);

echo json_encode(["alltime" => $allTime, "weekly" => $weekly]);
