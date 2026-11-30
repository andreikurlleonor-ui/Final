<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

$name = htmlspecialchars($_SESSION["user_name"] ?? "there", ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | GreenGage</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="logo">🌱 GreenGage</a>
        <a href="index.php" class="login-btn">Back to Home</a>
    </header>

    <main class="dashboard-main">
        <section class="dashboard-welcome">
            <span class="hero-tag">🌿 YOUR GREEN JOURNEY</span>
            <h1>Welcome back, <span><?php echo $name; ?>.</span></h1>
            <p>
                Your GreenGage account is ready. Explore campus sustainability
                quests and start turning small actions into a greener impact.
            </p>
            <div class="dashboard-actions">
                <a href="quests.php">Explore Quests</a>
                <a href="index.php">Visit Home</a>
            </div>
            <p class="dashboard-points" id="dashboardPoints">⭐ Loading your points...</p>
        </section>
    </main>
    <script>
        fetch("account_points.php")
            .then(async response => {
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.error || "Could not load your points.");
                }
                document.getElementById("dashboardPoints").textContent = `⭐ ${result.points} points`;
            })
            .catch(error => {
                document.getElementById("dashboardPoints").textContent = error.message;
                console.error("Could not load points balance:", error);
            });
    </script>
    <script src="js/cursor.js?v=1"></script>
</body>
</html>
