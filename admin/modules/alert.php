<?php
include '../../config/db.php'; // Database connection

session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: login.php");
  exit();
}

$response = null;

// --- SEND NOTIFICATION ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['message'])) {
    $sender_id = 1; // Admin ID (ya session se)
    $receiver_role = "all"; // Sab ke liye
    $receiver_id = NULL;
    $message = trim($_POST['message']);

    $sql = "INSERT INTO notifications (sender_id, receiver_id, receiver_role, message)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $sender_id, $receiver_id, $receiver_role, $message);

    if ($stmt->execute()) {
        $response = ["status" => "success", "message" => "Notification sent successfully!"];
    } else {
        $response = ["status" => "error", "message" => "Error: " . $stmt->error];
    }
}

// --- DELETE NOTIFICATION ---
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $del_sql = "DELETE FROM notifications WHERE id = ?";
    $del_stmt = $conn->prepare($del_sql);
    $del_stmt->bind_param("i", $delete_id);
    if ($del_stmt->execute()) {
        $response = ["status" => "success", "message" => "Notification deleted successfully!"];
    } else {
        $response = ["status" => "error", "message" => "Error deleting notification!"];
    }
}

// --- FETCH NOTIFICATIONS SENT BY ADMIN ---
$sql = "SELECT * FROM notifications WHERE sender_id = 1 ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send Notification</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6dd5fa, #2980b9);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
            padding: 40px 10px;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
            margin-bottom: 30px;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        textarea {
            width: 100%;
            height: 120px;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
            outline: none;
            resize: none;
            box-sizing: border-box;
            transition: 0.3s;
        }
        textarea:focus {
            border-color: #2980b9;
            box-shadow: 0 0 5px rgba(41, 128, 185, 0.5);
        }
        button {
            background: #2980b9;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }
        button:hover {
            background: #1f6391;
        }

        /* History Section */
        .history {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 700px;
        }
        .history h3 {
            margin-bottom: 15px;
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #2980b9;
            color: white;
        }
        tr:hover {
            background: #f1f7ff;
        }
        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
        }
        .delete-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Send Notification</h2>
    <form method="POST">
        <textarea name="message" placeholder="Write your message here..." required></textarea>
        <br>
        <button type="submit">Send</button>
    </form>
</div>

<hr style="width:90%; border:1px solid rgba(255,255,255,0.4); margin-bottom:30px;">

<div class="history">
    <h3>📜 Sent Notifications</h3>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Message</th>
                <th>Time</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars(substr($row['message'], 0, 60)) ?><?= strlen($row['message']) > 60 ? '...' : '' ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <button class="delete-btn" onclick="confirmDelete(<?= $row['id'] ?>)">Delete</button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#666;">📭 No notifications sent yet!</p>
    <?php endif; ?>
</div>

<?php if ($response): ?>
<script>
Swal.fire({
    icon: '<?php echo $response["status"]; ?>',
    title: '<?php echo ucfirst($response["status"]); ?>',
    text: '<?php echo $response["message"]; ?>',
    confirmButtonColor: '#2980b9'
});
</script>
<?php endif; ?>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This notification will be permanently deleted!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "No, cancel"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "?delete=" + id;
        }
    });
}
</script>

</body>
</html>
