<?php
include "../../config/db.php"; // DB connection

session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: login.php");
  exit();
}

// Fetch all issue/return records
$query = "SELECT ib.id, u.fullname, u.role, b.title, ib.issue_date, ib.return_date, ib.duration, ib.status
          FROM issued_books ib
          JOIN users u ON ib.user_id = u.id
          JOIN books b ON ib.book_id = b.id
          ORDER BY ib.issue_date DESC";
$res = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Issue & Return History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f9f9f9;
        }

        h2 {
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #007BFF;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .search-box {
            margin-bottom: 15px;
            padding: 8px;
            width: 100%;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
    </style>
</head>

<body>
    <h2>Library Issue & Return History</h2>

    <input type="text" id="searchBox" class="search-box" placeholder="Search by User or Book..." onkeyup="filterTable()">

    <table id="historyTable">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Book</th>
            <th>Issue Date</th>
            <th>Return Date</th>
            <th>Duration</th>
            <th>Fine</th>
            <th>Status</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($res)) {
            $fine = "0";
            if ($row['role'] == 'teacher') {
                $fineText = "N/A (Teacher exempt)";
            } else {
                $issueDate = new DateTime($row['issue_date']);
                $returnDate = $row['return_date'] ? new DateTime($row['return_date']) : new DateTime();
                $daysDiff = $issueDate->diff($returnDate)->days;

                if ($row['duration'] == '7 Days' && $daysDiff > 7) $fine = ($daysDiff - 7) * 2;
                elseif ($row['duration'] == '14 Days' && $daysDiff > 14) $fine = ($daysDiff - 14) * 2;
                elseif ($row['duration'] == 'Semester' && $daysDiff > 120) $fine = ($daysDiff - 120) * 2;
                else $fine = 0;
                $fineText = "₹" . $fine;
            }
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['fullname'] ?></td>
                <td><?= ucfirst($row['role']) ?></td>
                <td><?= $row['title'] ?></td>
                <td><?= $row['issue_date'] ?></td>
                <td><?= $row['return_date'] ? $row['return_date'] : "-" ?></td>
                <td><?= $row['duration'] ?></td>
                <td><?= $fineText ?></td>
                <td><?= ucfirst($row['status']) ?></td>
            </tr>
        <?php } ?>
    </table>

    <script>
        function filterTable() {
            let input = document.getElementById("searchBox").value.toLowerCase();
            let rows = document.querySelectorAll("#historyTable tr:not(:first-child)");
            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(input) ? "" : "none";
            });
        }
    </script>
</body>

</html>