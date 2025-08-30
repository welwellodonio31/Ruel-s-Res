<?php
session_start();
include('databaseconn.php');

// ✅ Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// ✅ Get total users from database
$userCount = 0;
$sql = "SELECT COUNT(*) AS total FROM users";
$result = $conn->query($sql);
if ($result && $row = $result->fetch_assoc()) {
    $userCount = $row['total'];
}

// ✅ Fetch all users for table
$users = [];
$sql = "SELECT id, username, fullname FROM users";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        .card {
            transition: all 0.3s ease-in-out;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .stat-card h5 {
            font-size: 2rem;
        }
        #userTable {
            display: none; /* hidden by default */
        }
    </style>
    <script>
        function toggleUserTable() {
            let table = document.getElementById("userTable");
            table.style.display = (table.style.display === "none" ? "block" : "none");
        }
    </script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="fa-solid fa-gauge-high me-2"></i>My Dashboard
        </a>
        <div class="d-flex">
            <a href="logout.php" class="btn btn-outline-light rounded-3 fw-semibold">
                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
            </a>
        </div>
    </div>
</nav>

<!-- Dashboard Content -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-4 p-4">
                <h3 class="fw-bold text-primary mb-3">
                    <i class="fa-solid fa-user-circle me-2"></i>
                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
                </h3>
                <p class="text-muted">You are successfully logged in to your dashboard.</p>

                <!-- Stats Section -->
                <div class="row mt-4 g-4">
                    <div class="col-md-4">
                        <!-- 👇 Clickable Card -->
                        <div onclick="toggleUserTable()" class="card stat-card shadow-sm border-0 rounded-3 text-center p-4 bg-success text-white">
                            <h5><i class="fa-solid fa-users mb-2"></i></h5>
                            <h6>Total Users</h6>
                            <p class="fw-bold fs-4"><?php echo $userCount; ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card shadow-sm border-0 rounded-3 text-center p-4 bg-info text-white">
                            <h5><i class="fa-solid fa-database mb-2"></i></h5>
                            <h6>Records</h6>
                            <p class="fw-bold fs-4">320</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card shadow-sm border-0 rounded-3 text-center p-4 bg-warning text-dark">
                            <h5><i class="fa-solid fa-bell mb-2"></i></h5>
                            <h6>Notifications</h6>
                            <p class="fw-bold fs-4">5</p>
                        </div>
                    </div>
                </div>

                <!-- Users Table (Initially Hidden) -->
                <div id="userTable" class="mt-5">
                    <h4 class="fw-bold mb-3"><i class="fa-solid fa-users me-2"></i>User List</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No users found.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Extra Button -->
                <div class="text-center mt-4">
                    <a href="profile.php" class="btn btn-primary rounded-3 fw-semibold px-4">
                        <i class="fa-solid fa-id-badge me-2"></i>Go to Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
