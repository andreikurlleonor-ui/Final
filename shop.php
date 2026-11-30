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
    <title>Shop | GreenGage</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="logo">🌱 GreenGage</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="quests.php">Quests</a>
            <a href="leaderboard.php">Leaderboard</a>
            <a href="shop.php" class="active">Shop</a>
            <a href="feedback.php">Feedback</a>
        </nav>
        <div class="nav-buttons">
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
            <div class="points-display-large" id="pointsDisplay">Available Points: ⭐ —</div>
        </section>

        <section class="shop-section-title">
            <h2>🌿 Eco-Customizable Cursors</h2>
            <p>Browse and purchase unique nature-inspired cursors to personalize your experience!</p>
        </section>

        <section class="cursor-shop-grid">
            <div class="reward-card" data-cost="100">
                <div class="reward-preview">
                    <div class="reward-icon">🌿</div>
                </div>
                <h3>Fern Leaf Cursor</h3>
                <p>A fresh fern leaf that follows your clicks.</p>
                <div class="reward-price">⭐ 100 Points</div>
                <button class="reward-btn buy-cursor" data-cursor-key="fern" onclick="selectCursor('fern', 'Fern Leaf Cursor', 100)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="150">
                <div class="reward-preview">
                    <div class="reward-icon">🌱</div>
                </div>
                <h3>Seedling Sprout</h3>
                <p>Watch new life grow with every click.</p>
                <div class="reward-price">⭐ 150 Points</div>
                <button class="reward-btn buy-cursor" data-cursor-key="seedling" onclick="selectCursor('seedling', 'Seedling Sprout', 150)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="200">
                <div class="reward-preview">
                    <div class="reward-icon">🌻</div>
                </div>
                <h3>Sunflower Shine</h3>
                <p>A bright sunflower following your path.</p>
                <div class="reward-price">⭐ 200 Points</div>
                <button class="reward-btn buy-cursor" data-cursor-key="sunflower" onclick="selectCursor('sunflower', 'Sunflower Shine', 200)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="250">
                <div class="reward-preview">
                    <div class="reward-icon">🍀</div>
                </div>
                <h3>Lucky Clover</h3>
                <p>Four-leaf clover bringing good karma.</p>
                <div class="reward-price">⭐ 250 Points</div>
                <button class="reward-btn buy-cursor" data-cursor-key="clover" onclick="selectCursor('clover', 'Lucky Clover', 250)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="300">
                <div class="reward-preview">
                    <div class="reward-icon">🐢</div>
                </div>
                <h3>Turtle Pace</h3>
                <p>Slow and steady wins the green race.</p>
                <div class="reward-price">⭐ 300 Points</div>
                <button class="reward-btn buy-cursor" data-cursor-key="turtle" onclick="selectCursor('turtle', 'Turtle Pace', 300)">Preview & Buy</button>
            </div>

            <div class="reward-card" data-cost="400">
                <div class="reward-preview">
                    <div class="reward-icon">🦋</div>
                </div>
                <h3>Butterfly Bloom</h3>
                <p>Elegant butterfly on its flight path.</p>
                <div class="reward-price">⭐ 400 Points</div>
                <button class="reward-btn buy-cursor" data-cursor-key="butterfly" onclick="selectCursor('butterfly', 'Butterfly Bloom', 400)">Preview & Buy</button>
            </div>
        </section>

        <section class="shop-section-title">
            <h2>🎁 Sustainability Rewards</h2>
            <p>Redeem your hard-earned points for real-world rewards!</p>
        </section>

        <section class="reward-shop-grid">
            <div class="reward-card">
                <div class="reward-icon">🎫</div>
                <h3>Campus Merchandise</h3>
                <p>Official GreenGage t-shirts, mugs, and tote bags.</p>
                <div class="reward-price">⭐ 500 Points</div>
                <button class="reward-btn" onclick="redeemReward('merch', 'Campus Merchandise', 500)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">🏆</div>
                <h3>Gold Badge</h3>
                <p>Premium sustainability achievement badge.</p>
                <div class="reward-price">⭐ 1000 Points</div>
                <button class="reward-btn" onclick="redeemReward('badge', 'Gold Badge', 1000)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">☕</div>
                <h3>Coffee Discount</h3>
                <p>50% off at campus coffee shops.</p>
                <div class="reward-price">⭐ 300 Points</div>
                <button class="reward-btn" onclick="redeemReward('coffee', 'Coffee Discount', 300)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">🎁</div>
                <h3>Event Ticket</h3>
                <p>VIP access to sustainability workshops.</p>
                <div class="reward-price">⭐ 800 Points</div>
                <button class="reward-btn" onclick="redeemReward('event', 'Event Ticket', 800)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">🌱</div>
                <h3>Tree Planting</h3>
                <p>We plant a tree in your honor.</p>
                <div class="reward-price">⭐ 1500 Points</div>
                <button class="reward-btn" onclick="redeemReward('tree', 'Tree Planting', 1500)">Redeem</button>
            </div>

            <div class="reward-card">
                <div class="reward-icon">📖</div>
                <h3>Eco Guide E-book</h3>
                <p>Digital guide with green living tips.</p>
                <div class="reward-price">⭐ 200 Points</div>
                <button class="reward-btn" onclick="redeemReward('guide', 'Eco Guide E-book', 200)">Redeem</button>
            </div>
        </section>
    </main>

    <!-- CURSOR PREVIEW MODAL -->
    <div class="modal-overlay" id="cursorModal" style="display: none;">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <h2>💚 Preview Eco Cursor</h2>
            <div class="cursor-preview-box" id="cursorPreviewBox">
                <div class="preview-text">Move your mouse here to preview:</div>
            </div>
            <div class="selected-cursor-name" id="selectedCursorName"></div>
            <div class="purchase-info" id="purchaseInfo"></div>
            <button class="auth-submit" id="confirmPurchaseBtn" onclick="confirmPurchase()">Confirm Purchase</button>
        </div>
    </div>

    <script src="js/cursor.js?v=1"></script>
    <script>
        // Track current points balance
        let currentBalance = 0;
        let ownedCursors = [];
        let appliedCursor = null;

        // Selected cursor data for modal
        let selectedCursorData = null;

        // Update points display
        function updatePointsDisplay() {
            document.getElementById('pointsDisplay').textContent = "Available Points: ⭐ " + currentBalance;
        }

        function updateCursorButtons() {
            document.querySelectorAll(".buy-cursor").forEach(button => {
                const cursorKey = button.dataset.cursorKey;
                if (appliedCursor === cursorKey) {
                    button.textContent = "Active Cursor";
                    button.disabled = true;
                } else if (ownedCursors.includes(cursorKey)) {
                    button.textContent = "Apply Cursor";
                    button.disabled = false;
                } else {
                    button.textContent = "Preview & Buy";
                    button.disabled = false;
                }
            });
        }

        async function loadShopState() {
            const state = await window.GreenGageCursor.ready;
            if (!state) {
                throw new Error("Could not load your cursor and points. Refresh the page and try again.");
            }

            currentBalance = state.points;
            ownedCursors = state.ownedCursors;
            appliedCursor = state.activeCursor;
            updatePointsDisplay();
            updateCursorButtons();
        }

        // Open modal when clicking a cursor card's button
        function selectCursor(cursorKey, cursorName, cost) {
            selectedCursorData = { key: cursorKey, name: cursorName, cost: cost };

            // Show modal
            document.getElementById('cursorModal').style.display = 'flex';

            // Set preview box cursor
            const previewBox = document.getElementById('cursorPreviewBox');
            previewBox.style.setProperty(
                "--greengage-preview-cursor",
                window.GreenGageCursor.getCursorUrl(cursorKey)
            );

            // Update modal text
            document.getElementById('selectedCursorName').textContent = cursorName;

            const purchaseInfo = document.getElementById('purchaseInfo');
            const confirmBtn = document.getElementById('confirmPurchaseBtn');

            if (ownedCursors.includes(cursorKey)) {
                purchaseInfo.innerHTML = "<strong style='color: #287a43;'>✓ Already Owned! Click below to apply it.</strong>";
                confirmBtn.textContent = "Apply This Cursor";
            } else {
                purchaseInfo.innerHTML = "<strong>Price: </strong>⭐ " + cost + " Points";
                confirmBtn.textContent = "Purchase for ⭐ " + cost + " Points";
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('cursorModal').style.display = 'none';
            document.getElementById('cursorPreviewBox').style.removeProperty("--greengage-preview-cursor");
        }

        // Confirm purchase or apply cursor
        async function confirmPurchase() {
            if (!selectedCursorData) return;

            const cursorKey = selectedCursorData.key;
            const cursorName = selectedCursorData.name;
            const wasOwned = ownedCursors.includes(cursorKey);
            const confirmButton = document.getElementById("confirmPurchaseBtn");
            confirmButton.disabled = true;

            try {
                const state = await window.GreenGageCursor.updateCursor(
                    wasOwned ? "apply" : "purchase",
                    cursorKey
                );
                currentBalance = state.points;
                ownedCursors = state.ownedCursors;
                appliedCursor = state.activeCursor;
                updatePointsDisplay();
                updateCursorButtons();
                closeModal();
                alert(wasOwned
                    ? "✅ Cursor applied! 🌿 It will stay active across GreenGage."
                    : "🎉 You purchased " + cursorName + "! It is now active across GreenGage.");
            } catch (error) {
                alert(error.message);
                console.error("Could not purchase or apply cursor:", error);
            } finally {
                confirmButton.disabled = false;
            }
        }

        // Redeem a physical reward
        function redeemReward(rewardKey, rewardName, price) {
            if (price > currentBalance) {
                alert("Not enough points! You need " + price + " but have " + currentBalance + ".");
                return;
            }

            if (confirm("Redeem " + rewardName + " for ⭐ " + price + "?")) {
                currentBalance -= price;
                updatePointsDisplay();
                alert("🎉 " + rewardName + " redeemed successfully!");
            }
        }

        // Close modal when clicking outside
        document.getElementById('cursorModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        loadShopState().catch(error => {
            document.getElementById('pointsDisplay').textContent = error.message;
            console.error("Could not load shop account state:", error);
        });
    </script>

    <footer>
        <div class="footer-logo">🌱 GreenGage</div>
        <p>Growing a Greener CvSU, One Quest at a Time.</p>
        <small>© 2026 GreenGage. All rights reserved.</small>
    </footer>
</body>
</html>