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
    <title>Shop | GreeNgage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="logo">ðŸŒ± GreeNgage</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="quests.php">Quests</a>
            <a href="leaderboard.php">Leaderboard</a>
            <a href="upload_proof.php">Upload Proof</a>
            <a href="shop.php" class="active">Shop</a>
            <a href="feedback.php">Feedback</a>
        </nav>
        <div class="nav-buttons">
            <a href="dashboard.php" class="login-btn">Dashboard</a>
            <a href="logout.php" class="signup-btn">Logout</a>
        </div>
    </header>

    <main class="shop-page">
        <section class="shop-header">
            <span class="section-label">REWARDS SHOP</span>
            <h1>Eco Rewards & Cursors</h1>
            <p>Redeem your points for sustainability items and custom eco cursors!</p>
        </section>

        <section class="shop-info">
            <div class="points-display-large" id="pointsDisplay">Available Points: â­ â€”</div>
        </section>

        <section class="shop-section-title">
            <h2>ðŸŒ¿ Eco-Customizable Cursors</h2>
            <p>Browse and purchase unique nature-inspired cursors to personalize your experience!</p>
        </section>

        <section class="cursor-shop-grid">
            <div class="reward-card" data-cost="100">
                <div class="reward-preview" style="cursor: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ctext y=%2728%27 font-size=%2728%27%3EðŸŒ¿%3C/text%3E%3C/svg%3E') 16 16, pointer;">
                    <div class="reward-icon">ðŸŒ¿</div>
                </div>
                <h3>Fern Leaf Cursor</h3>
                <p>A fresh fern leaf that follows your clicks.</p>
                <div class="reward-price">â­ 100 Points</div>
                <button class="reward-btn buy-cursor" onclick="selectCursor('fern', 'Fern Leaf Cursor', 100)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="150">
                <div class="reward-preview" style="cursor: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ctext y=%2728%27 font-size=%2728%27%3EðŸŒ±%3C/text%3E%3C/svg%3E') 16 16, pointer;">
                    <div class="reward-icon">ðŸŒ±</div>
                </div>
                <h3>Seedling Sprout</h3>
                <p>Watch new life grow with every click.</p>
                <div class="reward-price">â­ 150 Points</div>
                <button class="reward-btn buy-cursor" onclick="selectCursor('seedling', 'Seedling Sprout', 150)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="200">
                <div class="reward-preview" style="cursor: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ctext y=%2728%27 font-size=%2728%27%3EðŸŒ»%3C/text%3E%3C/svg%3E') 16 16, pointer;">
                    <div class="reward-icon">ðŸŒ»</div>
                </div>
                <h3>Sunflower Shine</h3>
                <p>A bright sunflower following your path.</p>
                <div class="reward-price">â­ 200 Points</div>
                <button class="reward-btn buy-cursor" onclick="selectCursor('sunflower', 'Sunflower Shine', 200)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="250">
                <div class="reward-preview" style="cursor: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ctext y=%2728%27 font-size=%2728%27%3EðŸ€%3C/text%3E%3C/svg%3E') 16 16, pointer;">
                    <div class="reward-icon">ðŸ€</div>
                </div>
                <h3>Lucky Clover</h3>
                <p>Four-leaf clover bringing good karma.</p>
                <div class="reward-price">â­ 250 Points</div>
                <button class="reward-btn buy-cursor" onclick="selectCursor('clover', 'Lucky Clover', 250)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="300">
                <div class="reward-preview" style="cursor: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ctext y=%2728%27 font-size=%2728%27%3EðŸ¢%3C/text%3E%3C/svg%3E') 16 16, pointer;">
                    <div class="reward-icon">ðŸ¢</div>
                </div>
                <h3>Turtle Pace</h3>
                <p>Slow and steady wins the green race.</p>
                <div class="reward-price">â­ 300 Points</div>
                <button class="reward-btn buy-cursor" onclick="selectCursor('turtle', 'Turtle Pace', 300)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="400">
                <div class="reward-preview" style="cursor: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2732%27 height=%2732%27 viewBox=%270 0 32 32%27%3E%3Ctext y=%2728%27 font-size=%2728%27%3EðŸ¦‹%3C/text%3E%3C/svg%3E') 16 16, pointer;">
                    <div class="reward-icon">ðŸ¦‹</div>
                </div>
                <h3>Butterfly Bloom</h3>
                <p>Elegant butterfly on its flight path.</p>
                <div class="reward-price">â­ 400 Points</div>
                <button class="reward-btn buy-cursor" onclick="selectCursor('butterfly', 'Butterfly Bloom', 400)">Preview & Buy</button>
            </div>
        </section>

        <section class="shop-section-title">
            <h2>ðŸŽ Sustainability Rewards</h2>
            <p>Redeem your hard-earned points for real-world rewards!</p>
        </section>

        <section class="reward-shop-grid">
            <div class="reward-card">
                <div class="reward-icon">ðŸŽ«</div>
                <h3>Campus Merchandise</h3>
                <p>Official GreeNgage t-shirts, mugs, and tote bags.</p>
                <div class="reward-price">â­ 500 Points</div>
                <button class="reward-btn" onclick="redeemReward('merch', 'Campus Merchandise', 500)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">ðŸ†</div>
                <h3>Gold Badge</h3>
                <p>Premium sustainability achievement badge.</p>
                <div class="reward-price">â­ 1000 Points</div>
                <button class="reward-btn" onclick="redeemReward('badge', 'Gold Badge', 1000)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">â˜•</div>
                <h3>Coffee Discount</h3>
                <p>50% off at campus coffee shops.</p>
                <div class="reward-price">â­ 300 Points</div>
                <button class="reward-btn" onclick="redeemReward('coffee', 'Coffee Discount', 300)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">ðŸŽ</div>
                <h3>Event Ticket</h3>
                <p>VIP access to sustainability workshops.</p>
                <div class="reward-price">â­ 800 Points</div>
                <button class="reward-btn" onclick="redeemReward('event', 'Event Ticket', 800)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">ðŸŒ±</div>
                <h3>Tree Planting</h3>
                <p>We plant a tree in your honor.</p>
                <div class="reward-price">â­ 1500 Points</div>
                <button class="reward-btn" onclick="redeemReward('tree', 'Tree Planting', 1500)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">ðŸ“–</div>
                <h3>Eco Guide E-book</h3>
                <p>Digital guide with green living tips.</p>
                <div class="reward-price">â­ 200 Points</div>
                <button class="reward-btn" onclick="redeemReward('guide', 'Eco Guide E-book', 200)">Redeem</button>
            </div>
        </section>
    </main>

    <!-- CURSOR PREVIEW MODAL -->
    <div class="modal-overlay" id="cursorModal" style="display: none;">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <h2>ðŸ’š Preview Eco Cursor</h2>
            <div class="cursor-preview-box" id="cursorPreviewBox">
                <div class="preview-text">Move your mouse here to preview:</div>
            </div>
            <div class="selected-cursor-name" id="selectedCursorName"></div>
            <div class="purchase-info" id="purchaseInfo"></div>
            <button class="auth-submit" id="confirmPurchaseBtn" onclick="confirmPurchase()">Confirm Purchase</button>
        </div>
    </div>

    <script>
        // Track current points balance
        let currentBalance = 0;

        // Available cursor SVGs as data URIs
        const cursorSVGs = {
            fern: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Ctext y='28' font-size='28'%3EðŸŒ¿%3C/text%3E%3C/svg%3E",
            seedling: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Ctext y='28' font-size='28'%3EðŸŒ±%3C/text%3E%3C/svg%3E",
            sunflower: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Ctext y='28' font-size='28'%3EðŸŒ»%3C/text%3E%3C/svg%3E",
            clover: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Ctext y='28' font-size='28'%3EðŸ€%3C/text%3E%3C/svg%3E",
            turtle: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Ctext y='28' font-size='28'%3EðŸ¢%3C/text%3E%3C/svg%3E",
            butterfly: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Ctext y='28' font-size='28'%3EðŸ¦‹%3C/text%3E%3C/svg%3E"
        };

        // Get cursor URL string for a given key
        function getCursorURL(key) {
            return "url('" + cursorSVGs[key] + "') 16 16, auto";
        }

        // Load owned cursors from localStorage (survives page refresh)
        let ownedCursors = JSON.parse(localStorage.getItem('greengage_cursors')) || [];
        let appliedCursor = localStorage.getItem('greengage_applied_cursor') || null;

        // Apply saved cursor on page load
        if (appliedCursor && ownedCursors.includes(appliedCursor)) {
            applyCursorStyle(appliedCursor);
        }

        // Selected cursor data for modal
        let selectedCursorData = null;

        // Update points display
        function updatePointsDisplay() {
            document.getElementById('pointsDisplay').textContent = "Available Points: â­ " + currentBalance;
        }

        async function loadPointsBalance() {
            const response = await fetch("account_points.php");
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.error || "Could not load your points.");
            }
            currentBalance = Number(result.points);
            updatePointsDisplay();
        }

        // Open modal when clicking a cursor card's button
        function selectCursor(cursorKey, cursorName, cost) {
            selectedCursorData = { key: cursorKey, name: cursorName, cost: cost };

            // Show modal
            document.getElementById('cursorModal').style.display = 'flex';

            // Set preview box cursor
            const previewBox = document.getElementById('cursorPreviewBox');
            previewBox.style.cursor = getCursorURL(cursorKey);

            // Update modal text
            document.getElementById('selectedCursorName').textContent = cursorName;

            const purchaseInfo = document.getElementById('purchaseInfo');
            const confirmBtn = document.getElementById('confirmPurchaseBtn');

            if (ownedCursors.includes(cursorKey)) {
                purchaseInfo.innerHTML = "<strong style='color: #287a43;'>âœ“ Already Owned! Click below to apply it.</strong>";
                confirmBtn.textContent = "Apply This Cursor";
            } else {
                purchaseInfo.innerHTML = "<strong>Price: </strong>â­ " + cost + " Points";
                confirmBtn.textContent = "Purchase for â­ " + cost + " Points";
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('cursorModal').style.display = 'none';
            // Reset preview box cursor
            document.getElementById('cursorPreviewBox').style.cursor = 'default';
        }

        // Confirm purchase or apply cursor
        function confirmPurchase() {
            if (!selectedCursorData) return;

            const cursorKey = selectedCursorData.key;
            const cost = selectedCursorData.cost;
            const cursorName = selectedCursorData.name;

            // If already owned, just apply it
            if (ownedCursors.includes(cursorKey)) {
                appliedCursor = cursorKey;
                localStorage.setItem('greengage_applied_cursor', cursorKey);
                applyCursorStyle(cursorKey);
                closeModal();
                alert("âœ… Cursor applied! ðŸŒ¿ Your eco cursor is now active.");
                return;
            }

            // Check balance
            if (cost > currentBalance) {
                alert("Not enough points! You need " + cost + " but have " + currentBalance + ".");
                return;
            }

            // Process purchase
            currentBalance -= cost;
            updatePointsDisplay();

            // Save ownership
            ownedCursors.push(cursorKey);
            localStorage.setItem('greengage_cursors', JSON.stringify(ownedCursors));

            // Apply it
            appliedCursor = cursorKey;
            localStorage.setItem('greengage_applied_cursor', cursorKey);
            applyCursorStyle(cursorKey);

            closeModal();

            // Show success message
            setTimeout(() => {
                alert("ðŸŽ‰ Congratulations! You purchased " + cursorName + "! It's now active across the app.");
            }, 100);
        }

        // Apply cursor style to all interactive elements
        function applyCursorStyle(cursorKey) {
            const cursorURL = getCursorURL(cursorKey);

            // Apply to body (for normal areas)
            document.body.style.cursor = cursorURL;

            // Apply to reward cards
            document.querySelectorAll('.reward-card').forEach(card => {
                card.style.cursor = cursorURL;
            });

            // Apply to buttons
            document.querySelectorAll('.reward-btn').forEach(btn => {
                btn.style.cursor = cursorURL;
            });
        }

        // Redeem a physical reward
        function redeemReward(rewardKey, rewardName, price) {
            if (price > currentBalance) {
                alert("Not enough points! You need " + price + " but have " + currentBalance + ".");
                return;
            }

            if (confirm("Redeem " + rewardName + " for â­ " + price + "?")) {
                currentBalance -= price;
                updatePointsDisplay();
                alert("ðŸŽ‰ " + rewardName + " redeemed successfully!");
            }
        }

        // Close modal when clicking outside
        document.getElementById('cursorModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        loadPointsBalance().catch(error => {
            document.getElementById('pointsDisplay').textContent = error.message;
            console.error("Could not load points balance:", error);
        });
    </script>

    <footer>
        <div class="footer-logo">ðŸŒ± GreeNgage</div>
        <p>Growing a Greener CvSU, One Quest at a Time.</p>
        <small>Â© 2026 GreeNgage. All rights reserved.</small>
    </footer>
</body>
</html>