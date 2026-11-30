<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        header("Content-Type: application/json; charset=utf-8");
        http_response_code(401);
        echo json_encode(["error" => "Please log in before submitting proof."]);
        exit;
    }

    header("Location: login.html");
    exit;
}

$quests = [
    "waste-wise" => ["name" => "Waste Wise", "icon" => "♻️", "points" => 20],
    "bring-your-own" => ["name" => "Bring Your Own", "icon" => "🥤", "points" => 15],
    "paper-saving" => ["name" => "Paper Saving", "icon" => "🧹", "points" => 10],
    "educate-others" => ["name" => "Educate Others", "icon" => "📚", "points" => 30],
    "plant-a-tree" => ["name" => "Plant a Tree", "icon" => "🌱", "points" => 50],
    "bike-or-walk" => ["name" => "Bike or Walk", "icon" => "🚲", "points" => 25],
];

$selectedQuest = null;
if (array_key_exists("quest", $_GET)) {
    $requestedQuest = $_GET["quest"];
    if (!is_string($requestedQuest) || !isset($quests[$requestedQuest])) {
        http_response_code(400);
        exit("Invalid quest selected.");
    }
    $selectedQuest = $requestedQuest;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json; charset=utf-8");
    require "db.php";

    $quest = $_POST["quest"] ?? "";
    $description = $_POST["description"] ?? "";
    $file = $_FILES["proofImage"] ?? null;

    if (!is_string($quest) || !is_string($description) || !is_array($file)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid proof submission."]);
        exit;
    }

    $description = trim($description);
    if (!isset($quests[$quest]) || $description === "" || mb_strlen($description, "UTF-8") > 2000) {
        http_response_code(400);
        echo json_encode(["error" => "Choose a quest, add a description under 2,000 characters, and select an image."]);
        exit;
    }

    if (($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || ($file["size"] ?? 0) > 5 * 1024 * 1024) {
        http_response_code(400);
        echo json_encode(["error" => "The image upload failed or is larger than 5MB."]);
        exit;
    }

    $imageInfo = @getimagesize($file["tmp_name"]);
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = $finfo ? finfo_file($finfo, $file["tmp_name"]) : false;
    $allowedImages = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
    ];
    if (!$imageInfo || !$mimeType || !isset($allowedImages[$mimeType]) || $imageInfo["mime"] !== $mimeType) {
        http_response_code(400);
        echo json_encode(["error" => "Upload a valid JPG or PNG image."]);
        exit;
    }

    $uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . "proofs";
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        error_log("Proof upload failed: could not create the proof storage directory.");
        http_response_code(500);
        echo json_encode(["error" => "Could not save your image. Please try again."]);
        exit;
    }

    $filename = bin2hex(random_bytes(16)) . "." . $allowedImages[$mimeType];
    $imagePath = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file["tmp_name"], $imagePath)) {
        error_log("Proof upload failed: could not move the uploaded image.");
        http_response_code(500);
        echo json_encode(["error" => "Could not save your image. Please try again."]);
        exit;
    }

    try {
        $stmt = $conn->prepare(
            "INSERT INTO proof_submissions (user_id, quest, description, image_filename, image_mime, points, status)
             VALUES (?, ?, ?, ?, ?, ?, 'pending')"
        );
        $userId = (int)$_SESSION["user_id"];
        $points = $quests[$quest]["points"];
        $stmt->bind_param("issssi", $userId, $quest, $description, $filename, $mimeType, $points);
        $stmt->execute();
    } catch (mysqli_sql_exception $exception) {
        unlink($imagePath);
        error_log("Proof submission failed: " . $exception->getMessage());
        http_response_code(500);
        echo json_encode(["error" => "Could not save your submission. Please try again."]);
        exit;
    }

    echo json_encode(["success" => true]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    exit("Method not allowed.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Proof | GreenGage</title>
    <link rel="stylesheet" href="css/upload.css">
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="logo">🌱 GreenGage</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="quests.php">Quests</a>
            <a href="leaderboard.php">Leaderboard</a>
            <a href="shop.php">Shop</a>
            <a href="feedback.php">Feedback</a>
        </nav>
        <div class="nav-buttons">
            <a href="logout.php" class="signup-btn">Logout</a>
        </div>
    </header>

    <main class="upload-page">
        <section class="upload-header">
            <span class="section-label">SUBMIT EVIDENCE</span>
            <h1>Upload Proof<?php echo $selectedQuest !== null ? " for " . htmlspecialchars($quests[$selectedQuest]["name"], ENT_QUOTES, "UTF-8") : ""; ?></h1>
            <p>Show us what you've accomplished! Capture your sustainable actions.</p>
        </section>

        <section class="upload-content">
            <div class="upload-form-box">
                <form id="uploadForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="questSelect">Select Quest</label>
                        <select id="questSelect" name="quest" required>
                            <option value="">Choose a quest...</option>
                            <?php foreach ($quests as $questId => $questDetails): ?>
                                <option value="<?php echo htmlspecialchars($questId, ENT_QUOTES, "UTF-8"); ?>"<?php echo $selectedQuest === $questId ? " selected" : ""; ?>>
                                    <?php echo htmlspecialchars($questDetails["icon"] . " " . $questDetails["name"] . " - " . $questDetails["points"] . " Points", ENT_QUOTES, "UTF-8"); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="proofImage">Upload Photo</label>
                        <input type="file" id="proofImage" name="proofImage" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                        <small class="field-hint">Supports JPG and PNG. Maximum 5MB.</small>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4" maxlength="2000" placeholder="Describe what you did..." required></textarea>
                    </div>

                    <button type="submit" class="auth-submit">Submit Proof →</button>
                </form>

                <p id="uploadMessage" class="form-message" aria-live="polite"></p>
            </div>

            <div class="tips-box">
                <h3>💡 Tips for Proof</h3>
                <ul>
                    <li>Use clear, well-lit photos</li>
                    <li>Include yourself or your action in the photo</li>
                    <li>Describe your sustainable practice in detail</li>
                    <li>Submit within 7 days of completing the quest</li>
                </ul>
            </div>
        </section>
    </main>

    <script>
        const uploadForm = document.getElementById("uploadForm");
        const proofInput = document.getElementById("proofImage");

        if (proofInput) {
            proofInput.addEventListener("change", function() {
                const file = this.files[0];
                if (file) {
                    const previewHint = document.querySelector('.field-hint');
                    previewHint.textContent = "Selected: " + file.name;
                    previewHint.style.color = "#287a43";
                }
            });
        }

        if (uploadForm) {
            uploadForm.addEventListener("submit", async function(event) {
                event.preventDefault();

                const quest = document.getElementById("questSelect").value;
                const description = document.getElementById("description").value.trim();
                const imageFile = document.getElementById("proofImage").files[0];
                const messageEl = document.getElementById("uploadMessage");

                if (!quest || !description || !imageFile) {
                    messageEl.textContent = "Please fill in all fields.";
                    messageEl.className = "form-message error";
                    return;
                }

                if (imageFile.size > 5 * 1024 * 1024) {
                    messageEl.textContent = "File size must be under 5MB.";
                    messageEl.className = "form-message error";
                    return;
                }

                const formData = new FormData();
                formData.append("quest", quest);
                formData.append("description", description);
                formData.append("proofImage", imageFile);

                const submitButton = uploadForm.querySelector('button[type="submit"]');
                submitButton.disabled = true;
                submitButton.textContent = "Uploading...";

                try {
                    const response = await fetch("upload_proof.php", {
                        method: "POST",
                        body: formData
                    });
                    const result = await response.json();

                    if (!response.ok || result.success !== true) {
                        messageEl.textContent = result.error || "Submission failed. Please try again.";
                        messageEl.className = "form-message error";
                        return;
                    }

                    messageEl.textContent = "Proof submitted successfully! Points may take a moment to update.";
                    messageEl.className = "form-message success";
                    uploadForm.reset();
                    document.querySelector('.field-hint').textContent = "Supports JPG and PNG. Maximum 5MB.";
                    document.querySelector('.field-hint').style.color = "";
                } catch (error) {
                    console.error("Upload failed:", error);
                    messageEl.textContent = "Could not connect to the server. Please try again.";
                    messageEl.className = "form-message error";
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = "Submit Proof →";
                }
            });
        }
    </script>

    <footer>
        <div class="footer-logo">🌱 GreenGage</div>
        <p>Growing a Greener CvSU, One Quest at a Time.</p>
        <small>© 2026 GreenGage. All rights reserved.</small>
    </footer>
    <script src="js/cursor.js?v=1"></script>
</body>
</html>