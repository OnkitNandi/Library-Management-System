<?php
include '../../config/db.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: login.php");
  exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    // Check if username already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $response = [
            "status" => "error",
            "message" => "⚠️ Username already taken."
        ];
    } else {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into DB
        $stmt = $conn->prepare("INSERT INTO users (fullname, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $username, $hashedPassword, $role);

        if ($stmt->execute()) {
            $userId = $stmt->insert_id; // last inserted ID
            $response = [
                "status" => "success",
                "message" => "✅ Member added successfully!",
                "userid" => $userId,
                "username" => $username,
                "password" => $password,
                "role" => $role
            ];
        } else {
            $response = [
                "status" => "error",
                "message" => "❌ Error: " . $conn->error
            ];
        }
    }

    $stmt->close();
    echo json_encode($response);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Member</title>
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #e0eafc, #9ebde9);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-box {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      width: 400px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    input, select {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #0066cc;
      border: none;
      border-radius: 6px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #004a99;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Add Member</h2>
    <form id="addMemberForm">
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <select name="role" required>
        <option value="">Select Role</option>
        <option value="student">Student</option>
        <option value="teacher">Teacher</option>
        <option value="admin">Admin</option>
      </select>
      <button type="submit">Add Member</button>
    </form>
  </div>

  <script>
    document.getElementById("addMemberForm").addEventListener("submit", function(e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch("add_member.php", {
        method: "POST",
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === "success") {
          Swal.fire({
            icon: "success",
            title: "Member Added!",
            html: `
              <b>User ID:</b> ${data.userid}<br>
              <b>Username:</b> ${data.username}<br>
              <b>Password:</b> ${data.password}<br>
              <b>Role:</b> ${data.role}
            `,
            confirmButtonColor: "#3085d6"
          });
          document.getElementById("addMemberForm").reset();
        } else {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: data.message
          });
        }
      })
      .catch(err => {
        Swal.fire("Error", err.message, "error");
      });
    });
  </script>
</body>
</html>