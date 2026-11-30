<?php
session_start();
$isLoggedIn = isset($_SESSION["user_id"]);
$isAdmin = $isLoggedIn && ($_SESSION["role"] ?? "") === "admin";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GreenGage | Grow a Greener Campus</title>

    <link rel="stylesheet" href="css/home.css?v=7">
</head>

<body>

    <!-- NAVIGATION BAR -->
    <header class="navbar" id="home">

        <a href="#home" class="logo">🌱 GreenGage</a>

        <nav>
            <a href="index.php#home" class="active">Home</a>
            <a href="quests.php">Quests</a>
            <a href="leaderboard.php">Leaderboard</a>
            <a href="shop.php">Shop</a>
            <a href="feedback.php">Feedback</a>
        </nav>

        <div class="nav-buttons">
            <?php if ($isLoggedIn): ?>
                <?php if ($isAdmin): ?>
                    <a href="admin.php" class="login-btn">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php" class="signup-btn">Logout</a>
            <?php else: ?>
                <a href="login.html" class="login-btn">Log In</a>
                <a href="register.html" class="signup-btn">Get Started</a>
            <?php endif; ?>
        </div>

    </header>


    <!-- HERO SECTION -->
    <main class="hero">

        <div class="hero-content">

            <span class="hero-tag">
                🌿 GROW A GREENER CAMPUS
            </span>

            <h1>
                Small Actions.<br>
                <span>Greener Impact.</span>
            </h1>

            <p>
                Make a difference on campus through simple challenges,
                meaningful actions, and a community that cares.
                Every quest brings us one step closer to a greener campus.
            </p>

            <div class="hero-buttons">

                <a href="#quests" class="primary-btn">
                    Explore Quests →
                </a>

                <a href="#about" class="secondary-btn">
                    Learn More
                </a>

            </div>

            <div class="hero-note">
                🌱 Together, let's make every action count.
            </div>

        </div>


        <!-- HERO VISUAL -->
        <div class="hero-visual">

            <div class="visual-circle">
                <span class="plant-icon">🌳</span>
            </div>

            <div class="floating-card card-one">
                <span>♻️</span>
                <div>
                    <strong>Go Sustainable</strong>
                    <small>One action at a time</small>
                </div>
            </div>

            <div class="floating-card card-two">
                <span>🏆</span>
                <div>
                    <strong>Earn Rewards</strong>
                    <small>Make your actions count</small>
                </div>
            </div>

        </div>

    </main>


    <!-- ABOUT SECTION -->
    <section class="about" id="about">

        <div class="about-content">

            <span class="section-label">ABOUT GREENNGAGE</span>

            <h2>
                A Greener Campus Starts With <span>You.</span>
            </h2>

            <p>
                GreenGage is a gamified campus engagement platform
                designed to encourage students to participate in
                sustainability initiatives and campus activities.
            </p>

            <p>
                Through interactive quests, photo submissions,
                achievements, and rewards, students can turn
                simple everyday actions into meaningful contributions
                to a cleaner and more engaging campus environment.
            </p>

        </div>

        <div class="about-highlight">
            <span>🌎</span>
            <h3>Small Steps, Big Difference</h3>
            <p>
                Every completed quest is another step toward
                building a more responsible campus community.
            </p>
        </div>

    </section>


    <!-- FEATURES SECTION -->
    <section class="features" id="features">

        <div class="section-heading">

            <span>WHAT YOU CAN DO</span>

            <h2>Make Every Action Matter.</h2>

            <p>
                Small efforts can create a meaningful impact.
            </p>

        </div>


        <div class="feature-container">

            <div class="feature-card">
                <div class="feature-icon">🌿</div>

                <h3>Complete Quests</h3>

                <p>
                    Take on daily and weekly challenges that
                    promote a cleaner and greener campus.
                </p>
            </div>


            <div class="feature-card">
                <div class="feature-icon">🏅</div>

                <h3>Earn Rewards</h3>

                <p>
                    Collect points, unlock badges, and
                    celebrate your sustainability achievements.
                </p>
            </div>


            <div class="feature-card">
                <div class="feature-icon">🤝</div>

                <h3>Make an Impact</h3>

                <p>
                    Participate in campus activities and
                    inspire others to take action.
                </p>
            </div>

        </div>

    </section>


    <!-- QUESTS SECTION -->
    <section class="quests" id="quests">

        <div class="section-heading">

            <span>YOUR NEXT ADVENTURE</span>

            <h2>Ready for a Green Quest?</h2>

            <p>
                Every small action counts. Here are some examples
                of challenges you can take on.
            </p>

        </div>


        <div class="quest-container">

            <a class="quest-card" href="upload_proof.php?quest=waste-wise">
                <div class="quest-icon">♻️</div>
                <span class="quest-type">DAILY QUEST</span>
                <h3>Waste Wise</h3>
                <p>Properly segregate your waste and dispose of it in the correct bins.</p>
                <div class="quest-reward">⭐ 20 Points</div>
            </a>

            <a class="quest-card" href="upload_proof.php?quest=bring-your-own">
                <div class="quest-icon">🥤</div>
                <span class="quest-type">DAILY QUEST</span>
                <h3>Bring Your Own</h3>
                <p>Use a reusable tumbler instead of purchasing single-use plastic bottles.</p>
                <div class="quest-reward">⭐ 15 Points</div>
            </a>

            <a class="quest-card" href="upload_proof.php?quest=paper-saving">
                <div class="quest-icon">🧹</div>
                <span class="quest-type">DAILY QUEST</span>
                <h3>Paper Saving</h3>
                <p>Print documents only when necessary. Use double-sided printing when possible.</p>
                <div class="quest-reward">⭐ 10 Points</div>
            </a>

        </div>

    </section>


    <!-- ACCOUNT SECTION -->
    <section class="account" id="account">

        <span class="section-label">JOIN THE MOVEMENT</span>

        <h2>Your Green Journey Starts Here.</h2>

        <p>
            Be part of a community that takes action
            for a cleaner and greener campus.
        </p>

        <div class="account-buttons">

            <a href="login.html" class="primary-btn">
                Log In to Your Account →
            </a>

            <a href="register.html" class="secondary-btn">
                Create an Account
            </a>

        </div>

    </section>


    <!-- FOOTER -->
    <footer>

        <div class="footer-logo">
            🌱 GreenGage
        </div>

        <p>
            Growing a Greener CvSU, One Quest at a Time.
        </p>

        <small>
            © 2026 GreenGage. All rights reserved.
        </small>

    </footer>

<?php if ($isLoggedIn): ?>
    <script src="js/cursor.js?v=1"></script>
<?php endif; ?>
</body>
</html>