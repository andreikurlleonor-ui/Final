<?php
session_start();

// Block anyone who is not logged in OR does not have the 'admin' role
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | GreenGage</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-page">

    <aside class="admin-sidebar">
        <a href="admin.php" class="admin-brand">🌱 GreenGage</a>
        <nav class="admin-nav" aria-label="Admin navigation">
            <a href="dashboard.php"><span>🏠</span> Dashboard</a>
            <a class="active" href="admin.php"><span>👥</span> User Management</a>
            <a href="#users-card"><span>⭐</span> Leaderboard Points</a>
            <a href="#proof-submissions"><span>✓</span> Proof Review</a>
        </nav>
        <a class="sidebar-logout" href="logout.php">Logout</a>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <div>
                <p class="admin-eyebrow">ADMIN PANEL</p>
                <h1>User Management</h1>
            </div>
            <a class="header-logout" href="logout.php">Logout</a>
        </header>

        <section class="stats-grid" aria-label="User statistics">
            <article class="stat-card">
                <div class="stat-icon">👥</div>
                <div><p>Total Users</p><strong id="totalUsers">—</strong></div>
            </article>
            <article class="stat-card">
                <div class="stat-icon admin">◆</div>
                <div><p>Administrators</p><strong id="adminUsers">—</strong></div>
            </article>
            <article class="stat-card">
                <div class="stat-icon regular">✓</div>
                <div><p>Regular Users</p><strong id="regularUsers">—</strong></div>
            </article>
        </section>

        <section class="users-card" id="users-card">
            <div class="users-toolbar">
                <div>
                    <h2>All Users</h2>
                    <p>Manage access and edit points to update leaderboard rankings.</p>
                </div>
                <input id="userSearch" type="search" placeholder="Search users..." aria-label="Search users">
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Points</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        <tr><td colspan="6" class="loading-cell">Loading users...</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="submissions-card" id="proof-submissions">
            <div class="users-toolbar">
                <div>
                    <h2>Proof Submissions</h2>
                    <p id="submissionSummary">Review uploaded quest evidence.</p>
                </div>
                <button class="btn-refresh" type="button" onclick="loadSubmissions()">Refresh</button>
            </div>
            <div id="submissionList" class="submission-list" aria-live="polite">
                <p class="loading-cell">Loading submissions...</p>
            </div>
        </section>
    </main>

    <script>
        const currentAdminId = <?php echo (int)$_SESSION["user_id"]; ?>;

        let allUsers = [];

        // Fetch and display all users
        async function loadUsers() {
            const res = await fetch("admin_actions.php");
            if (!res.ok) {
                throw new Error("Could not load users.");
            }
            allUsers = await res.json();

            document.getElementById("totalUsers").textContent = allUsers.length;
            document.getElementById("adminUsers").textContent = allUsers.filter(user => user.role === "admin").length;
            document.getElementById("regularUsers").textContent = allUsers.filter(user => user.role !== "admin").length;

            renderUsers(allUsers);
        }

        function renderUsers(users) {
            const tbody = document.getElementById("userTableBody");
            tbody.innerHTML = "";

            if (!users.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="loading-cell">No users found.</td></tr>';
                return;
            }

            users.forEach(user => {
                const isSelf = Number(user.id) === currentAdminId;
                const toggleLabel = user.role === "admin" ? "Demote" : "Make Admin";
                const roleClass = user.role === "admin" ? "role-admin" : "role-user";

                const row = document.createElement("tr");
                row.innerHTML = `
                    <td><span class="user-id">#${user.id}</span></td>
                    <td><strong class="user-name">${escapeHtml(user.name)}</strong></td>
                    <td>${escapeHtml(user.email)}</td>
                    <td><span class="role-badge ${roleClass}">${escapeHtml(user.role)}</span></td>
                    <td>
                        <div class="points-editor">
                            <input type="number" min="0" max="2147483647" step="1"
                                id="points-${user.id}" value="${Number(user.points)}"
                                aria-label="Points for ${escapeHtml(user.name)}">
                            <button class="btn-save-points" onclick="savePoints(${user.id})">Save</button>
                        </div>
                    </td>
                    <td>
                        ${isSelf ? '<span class="current-user">Current account</span>' : `
                            <div class="action-buttons">
                                <button class="btn-toggle" onclick="updateUser('toggle_role', ${user.id}, '${escapeHtml(user.role)}')">${toggleLabel}</button>
                                <button class="btn-delete" onclick="updateUser('delete', ${user.id})">Delete</button>
                            </div>
                        `}
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        document.getElementById("userSearch").addEventListener("input", event => {
            const query = event.target.value.toLowerCase().trim();
            const filtered = allUsers.filter(user =>
                user.name.toLowerCase().includes(query) ||
                user.email.toLowerCase().includes(query) ||
                user.role.toLowerCase().includes(query)
            );
            renderUsers(filtered);
        });

        // Send promote/demote or delete request
        async function updateUser(action, userId, currentRole = "") {
            if (action === "delete" && !confirm("Are you sure you want to delete this user?")) {
                return;
            }

            const res = await fetch("admin_actions.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ action, user_id: userId, current_role: currentRole })
            });

            const data = await res.json();
            if (data.error) {
                alert(data.error);
            } else {
                await loadUsers();
            }
        }

        async function savePoints(userId) {
            const input = document.getElementById(`points-${userId}`);
            const points = Number(input.value);
            if (!Number.isInteger(points) || points < 0 || points > 2147483647) {
                alert("Points must be a whole number between 0 and 2,147,483,647.");
                return;
            }

            try {
                const response = await fetch("admin_actions.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ action: "update_points", user_id: userId, points })
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.error || "Could not update points.");
                }
                await loadUsers();
            } catch (error) {
                alert(error.message || "Could not connect to the server.");
            }
        }

        async function loadSubmissions() {
            const list = document.getElementById("submissionList");
            list.textContent = "Loading submissions...";

            try {
                const response = await fetch("admin_actions.php?resource=submissions");
                const data = await response.json();
                if (!response.ok) {
                    throw new Error(data.error || "Could not load proof submissions.");
                }

                renderSubmissions(data);
            } catch (error) {
                list.textContent = error.message || "Could not load proof submissions.";
            }
        }

        function renderSubmissions(submissions) {
            const list = document.getElementById("submissionList");
            const pendingCount = submissions.filter(item => item.status === "pending").length;
            document.getElementById("submissionSummary").textContent =
                `${pendingCount} pending · ${submissions.length} total`;
            list.replaceChildren();

            if (!submissions.length) {
                list.textContent = "No proof submissions yet.";
                return;
            }

            submissions.forEach(submission => {
                const card = document.createElement("article");
                card.className = "submission-item";

                const image = document.createElement("img");
                image.className = "submission-image";
                image.src = `proof_image.php?id=${encodeURIComponent(submission.id)}`;
                image.alt = `Proof photo for ${submission.quest_label}`;
                image.loading = "lazy";

                const details = document.createElement("div");
                details.className = "submission-details";

                const heading = document.createElement("h3");
                heading.textContent = submission.quest_label;

                const status = document.createElement("span");
                status.className = `submission-status status-${submission.status}`;
                status.textContent = submission.status;

                const submittedBy = document.createElement("p");
                submittedBy.textContent = `Submitted by ${submission.user_name} (${submission.user_email})`;

                const description = document.createElement("p");
                description.className = "submission-description";
                description.textContent = submission.description;

                const submittedAt = document.createElement("small");
                submittedAt.textContent =
                    `Submitted ${submission.created_at} · Quest reward: ${submission.points} points`;

                details.append(heading, status, submittedBy, description, submittedAt);

                const cardActions = document.createElement("div");
                cardActions.className = "submission-actions";
                if (submission.status === "pending") {
                    const approveButton = document.createElement("button");
                    approveButton.className = "btn-approve";
                    approveButton.type = "button";
                    approveButton.textContent = "Approve";
                    approveButton.addEventListener("click", () => reviewSubmission(submission.id, "approved"));

                    const rejectButton = document.createElement("button");
                    rejectButton.className = "btn-reject";
                    rejectButton.type = "button";
                    rejectButton.textContent = "Reject";
                    rejectButton.addEventListener("click", () => reviewSubmission(submission.id, "rejected"));
                    cardActions.append(approveButton, rejectButton);
                }

                card.append(image, details, cardActions);
                list.append(card);
            });
        }

        async function reviewSubmission(submissionId, status) {
            try {
                const response = await fetch("admin_actions.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ action: "review_submission", submission_id: submissionId, status })
                });
                const result = await response.json();
                if (!response.ok) {
                    alert(result.error || "Could not update the submission.");
                    return;
                }
                await loadSubmissions();
            } catch (error) {
                console.error("Could not review proof submission:", error);
                alert("Could not connect to the server. Please try again.");
            }
        }

        // Prevent XSS when rendering user names/emails
        function escapeHtml(text) {
            const div = document.createElement("div");
            div.textContent = text;
            return div.innerHTML;
        }

        Promise.all([loadUsers(), loadSubmissions()]).catch(error => {
            document.getElementById("userTableBody").innerHTML =
                `<tr><td colspan="6" class="loading-cell">${escapeHtml(error.message)}</td></tr>`;
        });
    </script>

    <script src="js/cursor.js?v=1"></script>
</body>
</html>
