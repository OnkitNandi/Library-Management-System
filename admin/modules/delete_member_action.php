<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../../login.php");
  exit();
}
$conn = new mysqli("localhost", "root", "", "library_system");
$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];

// Delete user
$sql = "DELETE FROM users WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}
?>
