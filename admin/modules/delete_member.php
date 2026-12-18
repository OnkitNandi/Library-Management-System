<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../../login.php");
    exit();
}
$conn = new mysqli("localhost", "root", "", "library_system");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$search = isset($_GET['search']) ? $_GET['search'] : "";
$sql = "SELECT * FROM users WHERE fullname LIKE ? ORDER BY fullname ASC";
$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Members</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        .btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .info {
            background: #2196F3;
            color: white;
        }

        .delete {
            background: #e74c3c;
            color: white;
        }
    </style>
</head>

<body>
    <h2>Update / Delete Members</h2>
    <form method="get">
        <input type="text" name="search" placeholder="Search member..."
            value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
    <br>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['role']; ?></td>
                <td>
                    <button class="btn info"
                        onclick='editMember(<?php echo json_encode($row); ?>)'>i</button>
                    <button class="btn delete"
                        onclick="deleteMember(<?php echo $row['id']; ?>, 
                                           '<?php echo $row['fullname']; ?>', 
                                           '<?php echo $row['username']; ?>')">
                        Delete
                    </button>
                </td>
            </tr>
        <?php } ?>
    </table>

    <script>
        function editMember(member) {
            Swal.fire({
                title: 'Update Member',
                html: `
          <input id="fullname" class="swal2-input" placeholder="Full Name" value="${member.fullname}">
          <input id="username" class="swal2-input" placeholder="Username" value="${member.username}">
          <select id="role" class="swal2-input">
            <option value="admin" ${member.role=="admin"?"selected":""}>Admin</option>
            <option value="teacher" ${member.role=="teacher"?"selected":""}>Teacher</option>
            <option value="student" ${member.role=="student"?"selected":""}>Student</option>
          </select>
        `,
                showCancelButton: true,
                confirmButtonText: 'Save Changes'
            }).then(result => {
                if (result.isConfirmed) {
                    let newData = {
                        id: member.id,
                        fullname: document.getElementById('fullname').value,
                        username: document.getElementById('username').value,
                        role: document.getElementById('role').value
                    };
                    // Compare
                    let changes = "";
                    for (let key in newData) {
                        if (newData[key] != member[key]) {
                            changes += `<b>${key}</b>: "${member[key]}" ➝ "${newData[key]}"<br>`;
                        }
                    }
                    if (changes == "") {
                        Swal.fire("No changes made");
                        return;
                    }
                    Swal.fire({
                        title: "Review Changes",
                        html: changes,
                        showCancelButton: true,
                        confirmButtonText: "Confirm Update"
                    }).then(c => {
                        if (c.isConfirmed) {
                            fetch("update_member_action.php", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json"
                                },
                                body: JSON.stringify(newData)
                            }).then(r => r.json()).then(res => {
                                if (res.success) Swal.fire("Updated!", "Member updated", "success").then(() => location.reload());
                                else Swal.fire("Error", res.message, "error");
                            });
                        }
                    });
                }
            });
        }

        function deleteMember(id, name, username) {
            Swal.fire({
                title: "Confirm Deletion",
                html: `
            <p>Are you sure you want to delete this member?</p>
            <b>ID:</b> ${id} <br>
            <b>Name:</b> ${name} <br>
            <b>Username:</b> ${username}
        `,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Final Confirmation",
                        text: "You are breaking all connections. This user will no longer be able to use the library.",
                        icon: "error",
                        showCancelButton: true,
                        confirmButtonText: "Yes, delete permanently",
                        cancelButtonText: "Cancel"
                    }).then((finalResult) => {
                        if (finalResult.isConfirmed) {
                            fetch("delete_member_action.php", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json"
                                    },
                                    body: JSON.stringify({
                                        id: id
                                    })
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        Swal.fire("Deleted!", "Member has been removed.", "success")
                                            .then(() => location.reload());
                                    } else {
                                        Swal.fire("Error", data.message, "error");
                                    }
                                });
                        }
                    });
                }
            });
        }
    </script>
</body>

</html>