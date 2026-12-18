<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="../assets/css/admin_dashboard_style.css">
</head>

<body>
    <div class="sidebar">
        <div>
            <h3>Library</h3>
            <a onclick="loadHome()">Home</a>
            <a onclick="loadBooks()">Books</a>
            <a onclick="loadMembers()">Members</a>
            <a onclick="loadIssueReturn()">Issue / Return</a>
            <a onclick="loadFinePenalties()">Fine & Penalties</a>
            <a onclick="loadHelpSupport()">Help / Support</a>
        </div>
        <div class="login-info-box">
            Login as : <span id="usernameDisplay">--</span>
        </div>
    </div>

    <div class="main">
        <div class="header">
            <h2>Welcome, <span id="nameDisplay">--</span></h2>
            <div class="time-logout">
                <div>Session Time: <span id="liveTimer">--:--:--</span></div>
                <button id="logoutBtn">Logout</button>
            </div>
        </div>
        <hr />
        <div id="contentArea"></div>
        <div class="footer">
            &copy; <span id="yearNow"></span> Berhampore Polytechnic College | All
            Rights Reserved
        </div>
    </div>

<!-- 1. Pehle PHP variables ko global JS object mein pass karein -->
    <script>
        window.USER_DATA = {
            fullname: <?php echo json_encode($_SESSION['user']['fullname'] ?? ''); ?>,
            username: <?php echo json_encode($_SESSION['user']['username'] ?? ''); ?>
        };
    </script>

    <!-- 2. Uske baad apni external JS file link karein -->
    <script src="../assets/js/admin_dashboard_main.js"></script>
</body>
</body>

</html>
