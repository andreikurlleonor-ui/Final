<?php
session_start();
require "db.php";
header("Content-Type: application/json");

// 1. Block non-admins from calling this API
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// 2. GET Request: Return all users
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (($_GET["resource"] ?? "") === "submissions") {
        $result = $conn->query(
            "SELECT p.id, p.quest, p.description, p.status, p.points, p.created_at,
                    u.name AS user_name, u.email AS user_email
             FROM proof_submissions p
             INNER JOIN users u ON u.id = p.user_id
             ORDER BY p.created_at DESC, p.id DESC"
        );
        $questLabels = [
            "waste-wise" => "Waste Wise",
            "bring-your-own" => "Bring Your Own",
            "paper-saving" => "Paper Saving",
            "educate-others" => "Educate Others",
            "plant-a-tree" => "Plant a Tree",
            "bike-or-walk" => "Bike or Walk",
        ];
        $submissions = $result->fetch_all(MYSQLI_ASSOC);
        foreach ($submissions as &$submission) {
            $submission["quest_label"] = $questLabels[$submission["quest"]] ?? $submission["quest"];
        }
        unset($submission);
        echo json_encode($submissions);
        exit;
    }

    $result = $conn->query("SELECT id, name, email, admin AS role, points FROM users ORDER BY id ASC");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
    exit;
}

// 3. POST Request: Review proof or manage a user
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data["action"] ?? "";

    if ($action === "review_submission") {
        $submissionId = (int)($data["submission_id"] ?? 0);
        $status = $data["status"] ?? "";
        if ($submissionId < 1 || !in_array($status, ["approved", "rejected"], true)) {
            http_response_code(400);
            echo json_encode(["error" => "Choose a valid submission and review decision."]);
            exit;
        }

        try {
            $conn->begin_transaction();

            $stmt = $conn->prepare(
                "SELECT user_id, points, status FROM proof_submissions WHERE id = ? FOR UPDATE"
            );
            $stmt->bind_param("i", $submissionId);
            $stmt->execute();
            $submission = $stmt->get_result()->fetch_assoc();

            if (!$submission || $submission["status"] !== "pending") {
                $conn->rollback();
                http_response_code(409);
                echo json_encode(["error" => "This submission has already been reviewed or no longer exists."]);
                exit;
            }

            if ($status === "approved") {
                $userId = (int)$submission["user_id"];
                $points = (int)$submission["points"];
                $award = $conn->prepare("UPDATE users SET points = points + ? WHERE id = ?");
                $award->bind_param("ii", $points, $userId);
                $award->execute();
                if ($award->affected_rows !== 1) {
                    throw new RuntimeException("Could not award points to the proof submitter.");
                }
            }

            $adminId = (int)$_SESSION["user_id"];
            $review = $conn->prepare(
                "UPDATE proof_submissions SET status = ?, reviewed_by = ?, reviewed_at = CURRENT_TIMESTAMP
                 WHERE id = ? AND status = 'pending'"
            );
            $review->bind_param("sii", $status, $adminId, $submissionId);
            $review->execute();
            if ($review->affected_rows !== 1) {
                throw new RuntimeException("Could not save the proof review decision.");
            }

            $conn->commit();
        } catch (Throwable $exception) {
            try {
                $conn->rollback();
            } catch (Throwable $rollbackException) {
                error_log("Proof review rollback failed: " . $rollbackException->getMessage());
            }
            error_log("Proof review failed: " . $exception->getMessage());
            http_response_code(500);
            echo json_encode(["error" => "Could not review this submission. Please try again."]);
            exit;
        }

        echo json_encode([
            "success" => true,
            "awarded_points" => $status === "approved" ? (int)$submission["points"] : 0,
        ]);
        exit;
    }

    $targetId = (int)($data["user_id"] ?? 0);

    if ($action === "update_points") {
        $points = filter_var($data["points"] ?? null, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 0, "max_range" => 2147483647],
        ]);
        if ($targetId < 1 || $points === false) {
            http_response_code(400);
            echo json_encode(["error" => "Enter a whole-number points balance from 0 to 2,147,483,647."]);
            exit;
        }

        $stmt = $conn->prepare("UPDATE users SET points = ? WHERE id = ?");
        $stmt->bind_param("ii", $points, $targetId);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            $check = $conn->prepare("SELECT id FROM users WHERE id = ?");
            $check->bind_param("i", $targetId);
            $check->execute();
            if (!$check->get_result()->fetch_assoc()) {
                http_response_code(404);
                echo json_encode(["error" => "User not found."]);
                exit;
            }
        }

        echo json_encode(["success" => true, "points" => $points]);
        exit;
    }

    // Prevent admin from accidentally modifying or deleting their own account
    if ($targetId === (int)$_SESSION["user_id"]) {
        http_response_code(400);
        echo json_encode(["error" => "You cannot modify your own admin account."]);
        exit;
    }

    if ($action === "toggle_role") {
        $newRole = ($data["current_role"] === "admin") ? "user" : "admin";
        $stmt = $conn->prepare("UPDATE users SET admin = ? WHERE id = ?");
        $stmt->bind_param("si", $newRole, $targetId);
        $stmt->execute();
        echo json_encode(["success" => true]);
        exit;
    }

    if ($action === "delete") {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $targetId);
        $stmt->execute();
        echo json_encode(["success" => true]);
        exit;
    }

    http_response_code(400);
    echo json_encode(["error" => "Unknown action."]);
    exit;
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed."]);
