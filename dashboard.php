<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="dashboard-bg">

<nav class="navbar navbar-dark bg-primary mb-5">
    <div class="container">
        <span class="navbar-brand mb-0 h1">My Dashboard</span>
        <a href="logout.php" class="btn btn-light">Logout</a>
    </div>
</nav>

<div class="container d-flex justify-content-center">
    <div class="dashboard-card">

        <h3 class="text-center mb-3">Welcome 👋</h3>

        <h4 class="text-center text-primary fw-bold mb-4">
            <?php echo htmlspecialchars($_SESSION['username']); ?>
        </h4>

        <div class="info-box p-3 rounded mb-3">
            <strong>Email:</strong><br>
            <?php echo htmlspecialchars($_SESSION['email']); ?>
        </div>

        <div class="info-box p-3 rounded mb-3">
            <strong>Account Status:</strong><br>
            Active User
        </div>

        <div class="text-center">
            <a href="logout.php" class="btn btn-danger px-4">Logout</a>
        </div>

    </div>
</div>

</body>
</html>
