<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quests | GreenGage</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="quests.css">
    
</head>
<body>
    <header class="navbar">
        <a href="index.html" class="logo">🌱 GreeNgage</a>
        <nav>
            <a href="index.html">Home</a>
            <a href="quests.php" class="active">Quests</a>
            <a href="leaderboard.php">Leaderboard</a>
            <a href="upload_proof.php">Upload Proof</a>
            <a href="shop.php">Shop</a>
            <a href="feedback.php">Feedback</a>
        </nav>
        <div class="nav-buttons">
            <a href="dashboard.php" class="login-btn">Dashboard</a>
            <a href="logout.php" class="signup-btn">Logout</a>
        </div>
    </header>

    <main class="quests-page">
        <section class="quests-header">
            <span class="section-label">YOUR MISSIONS</span>
            <h1>Explore Quests</h1>
            <p>Complete quests, earn points, and make a difference on campus.</p>
        </section>

        <section class="quest-filters">
            <button class="filter-btn active" onclick="filterQuests('all')">All Quests</button>
            <button class="filter-btn" onclick="filterQuests('daily')">Daily</button>
            <button class="filter-btn" onclick="filterQuests('weekly')">Weekly</button>
        </section>

        <section class="quest-container">
            <div class="quest-card" data-type="daily">
                <div class="quest-icon">♻️</div>
                <span class="quest-type">DAILY QUEST</span>
                <h3>Waste Wise</h3>
                <p>Properly segregate your waste and dispose of it in the correct bins.</p>
                <div class="quest-reward">⭐ 20 Points</div>
            </div>

            <div class="quest-card" data-type="daily">
                <div class="quest-icon">🥤</div>
                <span class="quest-type">DAILY QUEST</span>
                <h3>Bring Your Own</h3>
                <p>Use a reusable tumbler instead of purchasing single-use plastic bottles.</p>
                <div class="quest-reward">⭐ 15 Points</div>
            </div>

            <div class="quest-card" data-type="daily">
                <div class="quest-icon">🧹</div>
                <span class="quest-type">DAILY QUEST</span>
                <h3>Paper Saving</h3>
                <p>Print documents only when necessary. Use double-sided printing when possible.</p>
                <div class="quest-reward">⭐ 10 Points</div>
            </div>

            <div class="quest-card" data-type="weekly">
                <div class="quest-icon">📚</div>
                <span class="quest-type">WEEKLY QUEST</span>
                <h3>Educate Others</h3>
                <p>Share sustainability tips with at least one friend or classmate.</p>
                <div class="quest-reward">⭐ 30 Points</div>
            </div>

            <div class="quest-card" data-type="weekly">
                <div class="quest-icon">🌱</div>
                <span class="quest-type">WEEKLY QUEST</span>
                <h3>Plant a Tree</h3>
                <p>Join a campus tree planting activity or nurture a plant.</p>
                <div class="quest-reward">⭐ 50 Points</div>
            </div>

            <div class="quest-card" data-type="weekly">
                <div class="quest-icon">🚲</div>
                <span class="quest-type">WEEKLY QUEST</span>
                <h3>Bike or Walk</h3>
                <p>Choose to bike or walk to campus instead of using motorized transportation.</p>
                <div class="quest-reward">⭐ 25 Points</div>
            </div>
        </section>
    </main>

    <script>
        function filterQuests(filterType) {
            const questCards = document.querySelectorAll('.quest-card');
            const filterButtons = document.querySelectorAll('.filter-btn');

            filterButtons.forEach(btn => btn.classList.remove('active'));

            filterButtons.forEach(btn => {
                if ((filterType === 'all' && btn.textContent.includes('All')) ||
                    btn.textContent.toLowerCase().includes(filterType)) {
                    btn.classList.add('active');
                }
            });

            questCards.forEach(card => {
                const cardType = card.getAttribute('data-type');
                if (filterType === 'all' || cardType === filterType) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>

    <footer>
        <div class="footer-logo">🌱 GreeNgage</div>
        <p>Growing a Greener CvSU, One Quest at a Time.</p>
        <small>© 2026 GreeNgage. All rights reserved.</small>
    </footer>
</body>
</html>