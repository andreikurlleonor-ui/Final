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
    <title>Feedback | GreeNgage</title>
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
            <a href="shop.php">Shop</a>
            <a href="feedback.php" class="active">Feedback</a>
        </nav>
        <div class="nav-buttons">
            <a href="dashboard.php" class="login-btn">Dashboard</a>
            <a href="logout.php" class="signup-btn">Logout</a>
        </div>
    </header>

    <main class="feedback-page">
        <section class="feedback-header">
            <span class="section-label">HELP US IMPROVE</span>
            <h1>Send Feedback</h1>
            <p>Your thoughts matter! Help us make GreeNgage better.</p>
        </section>

        <section class="feedback-content">
            <div class="feedback-form-box">
                <form id="feedbackForm">
                    <div class="form-group">
                        <label for="feedbackType">Feedback Type</label>
                        <select id="feedbackType" name="type" required>
                            <option value="">Choose a category...</option>
                            <option value="bug">ðŸ› Bug Report</option>
                            <option value="suggestion">ðŸ’¡ Suggestion</option>
                            <option value="content">ðŸ“ Content Issue</option>
                            <option value="other">ðŸž Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="feedbackTopic">Topic</label>
                        <input
                            type="text"
                            id="feedbackTopic"
                            name="topic"
                            placeholder="Briefly describe the topic (e.g., Quest rewards, User dashboard)"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="feedbackMessage">Your Message</label>
                        <textarea
                            id="feedbackMessage"
                            name="message"
                            rows="6"
                            placeholder="Tell us more about your feedback..."
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="auth-submit">Send Feedback â†’</button>
                </form>

                <p id="feedbackMsg" class="form-message" aria-live="polite"></p>
            </div>

            <div class="feedback-categories">
                <h3>ðŸ“‹ Common Feedback</h3>
                <ul>
                    <li><strong>How do I earn more points?</strong> Complete quests and share your sustainable actions!</li>
                    <li><strong>Why was my proof rejected?</strong> Check submission guidelines and improve photo quality.</li>
                    <li><strong>I have a new quest idea!</strong> Use the Bug Report category to suggest it.</li>
                    <li><strong>The leaderboard isn't updating.</strong> Contact system administrators for help.</li>
                </ul>
            </div>
        </section>
    </main>

    <script>
        const feedbackForm = document.getElementById("feedbackForm");

        if (feedbackForm) {
            feedbackForm.addEventListener("submit", async function(event) {
                event.preventDefault();

                const type = document.getElementById("feedbackType").value;
                const topic = document.getElementById("feedbackTopic").value.trim();
                const message = document.getElementById("feedbackMessage").value.trim();
                const msgEl = document.getElementById("feedbackMsg");

                if (!type || !topic || !message) {
                    msgEl.textContent = "Please fill in all fields.";
                    msgEl.className = "form-message error";
                    return;
                }

                const formData = new FormData(feedbackForm);
                const submitBtn = feedbackForm.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.textContent = "Sending...";

                try {
                    const response = await fetch("feedback.php", {
                        method: "POST",
                        body: formData
                    });
                    const result = await response.json();

                    if (!response.ok || result.success !== true) {
                        msgEl.textContent = result.error || "Could not send feedback. Please try again.";
                        msgEl.className = "form-message error";
                        return;
                    }

                    msgEl.textContent = "Thank you! Your feedback has been sent. We'll get back to you soon.";
                    msgEl.className = "form-message success";
                    feedbackForm.reset();
                } catch (error) {
                    console.error("Feedback submission failed:", error);
                    msgEl.textContent = "Could not connect to the server. Please try again.";
                    msgEl.className = "form-message error";
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = "Send Feedback â†’";
                }
            });
        }
    </script>

    <footer>
        <div class="footer-logo">ðŸŒ± GreeNgage</div>
        <p>Growing a Greener CvSU, One Quest at a Time.</p>
        <small>Â© 2026 GreeNgage. All rights reserved.</small>
    </footer>
</body>
</html>