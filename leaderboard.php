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
    <title>Leaderboard | GreeNgage</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="leaderboard.css">

</head>
<body>
    <header class="navbar">
        <a href="index.html" class="logo">🌱 GreeNgage</a>
        <nav>
            <a href="index.html">Home</a>
            <a href="quests.php">Quests</a>
            <a href="leaderboard.php" class="active">Leaderboard</a>
            <a href="upload_proof.php">Upload Proof</a>
            <a href="shop.php">Shop</a>
            <a href="feedback.php">Feedback</a>
        </nav>
        <div class="nav-buttons">
            <a href="dashboard.php" class="login-btn">Dashboard</a>
            <a href="logout.php" class="signup-btn">Logout</a>
        </div>
    </header>

    <main class="leaderboard-page">
        <section class="leaderboard-header">
            <span class="section-label">COMPETITION</span>
            <h1>Student Leaderboard</h1>
            <p>Who's protecting our campus? Compete with fellow students!</p>
        </section>

        <section class="leaderboard-tabs">
            <button class="tab-btn active" onclick="showLeaderboard('alltime', this)">All-Time</button>
            <button class="tab-btn" onclick="showLeaderboard('weekly', this)">This Week</button>
        </section>

        <section class="leaderboard-container">
            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Student</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody id="leaderboardBody">
                    <tr><td colspan="3">Loading leaderboard...</td></tr>
                </tbody>
            </table>

            <div class="your-rank-card">
                <h3>Your Standing</h3>
                <p class="rank-number" id="userRank">Loading rank...</p>
                <div class="points-display" id="userPoints">⭐ Loading points...</div>
            </div>
        </section>
    </main>

    <script>
        const currentUserId = <?php echo (int)$_SESSION["user_id"]; ?>;
        let leaderboardData = null;
        let activeLeaderboard = "alltime";

        function showLeaderboard(type, btnEl) {
            const tabBtns = document.querySelectorAll('.tab-btn');
            tabBtns.forEach(btn => btn.classList.remove('active'));
            btnEl.classList.add('active');
            activeLeaderboard = type;
            if (leaderboardData) {
                renderLeaderboard();
            }
        }

        function renderLeaderboard() {
            const tbody = document.getElementById('leaderboardBody');
            const data = leaderboardData[activeLeaderboard];
            tbody.replaceChildren();

            data.forEach((user, index) => {
                const tr = document.createElement('tr');
                tr.className = `rank-row ${["first", "second", "third"][index] || "regular"}`;
                const rank = document.createElement('td');
                rank.textContent = index + 1;
                const name = document.createElement('td');
                name.textContent = user.name;
                const points = document.createElement('td');
                points.textContent = user.points.toLocaleString();
                tr.append(rank, name, points);
                tbody.appendChild(tr);
            });

            if (!data.length) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 3;
                cell.textContent = "No leaderboard entries yet.";
                row.appendChild(cell);
                tbody.appendChild(row);
            }

            const userIndex = data.findIndex(user => user.id === currentUserId);
            document.getElementById("userRank").textContent = userIndex < 0
                ? "Not ranked"
                : `${userIndex + 1}${ordinalSuffix(userIndex + 1)} Place`;
            document.getElementById("userPoints").textContent = userIndex < 0
                ? "⭐ — Points"
                : `⭐ ${data[userIndex].points.toLocaleString()} Points`;
        }

        function ordinalSuffix(rank) {
            if (rank % 100 >= 11 && rank % 100 <= 13) {
                return "th";
            }
            return ["th", "st", "nd", "rd"][rank % 10] || "th";
        }

        async function loadLeaderboard() {
            const response = await fetch("leaderboard_data.php");
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.error || "Could not load the leaderboard.");
            }
            leaderboardData = result;
            renderLeaderboard();
        }

        loadLeaderboard().catch(error => {
            const row = document.createElement("tr");
            const cell = document.createElement("td");
            cell.colSpan = 3;
            cell.textContent = error.message;
            row.appendChild(cell);
            document.getElementById("leaderboardBody").replaceChildren(row);
            document.getElementById("userRank").textContent = "Unavailable";
            document.getElementById("userPoints").textContent = error.message;
            console.error("Could not load leaderboard:", error);
        });
    </script>

    <footer>
        <div class="footer-logo">🌱 GreeNgage</div>
        <p>Growing a Greener CvSU, One Quest at a Time.</p>
        <small>© 2026 GreeNgage. All rights reserved.</small>
    </footer>
</body>
</html>