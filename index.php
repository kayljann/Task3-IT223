<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "hr";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM employee_details_view ORDER BY `Employee ID`";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Employee Details</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 30px;
            background-color: #f5f5f5;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px 14px;
            text-align: left;
        }

        th {
            background-color: #969697;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e8e8e8;
        }

        .no-data {
            padding: 20px;
            color: #888;
        }
    </style>
</head>
<body>

<h1>Employee Details</h1>

<?php if ($result && $result->num_rows > 0): ?>
<table>
    <thead>
        <tr>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Job Title</th>
            <th>Employment Date</th>
            <th>Manager Name</th>
            <th>Department Name</th>
            <th>Location</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['Employee ID']) ?></td>
            <td><?= htmlspecialchars($row['Name']) ?></td>
            <td><?= htmlspecialchars($row['Job Title']) ?></td>
            <td><?= htmlspecialchars($row['Employment Date'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($row['Manager Name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($row['Department Name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($row['Location'] ?? 'N/A') ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <p class="no-data">No employee records found.</p>
<?php endif; ?>

</body>
</html>
<?php $conn->close(); ?>
