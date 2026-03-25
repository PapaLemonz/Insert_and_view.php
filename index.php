<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Practice Website</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 10px; }
        th { background: #f4f4f4; }
        form { margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>Add User</h2>
<form method="POST" action="insert.php">
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="password" placeholder="Password" required>
    <button type="submit">Add</button>
</form>

<h2>User List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

<?php
$stmt = $conn->query("SELECT * FROM users");
$users = $stmt->fetchAll();

if ($users) {
    foreach ($users as $row) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['email']}</td>
                <td>
                    <a href='delete.php?id={$row['id']}'>Delete</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No data</td></tr>";
}
?>
</table>

</body>
</html>
