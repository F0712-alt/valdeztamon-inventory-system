<?php
include 'db.php';

// Fetch all records from the database
$result = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sample CRUD - Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: rgb(245, 247, 250); color: rgb(33, 37, 41); }
        h2 { color: rgb(44, 62, 80); }
        a { text-decoration: none; padding: 8px 12px; background: rgb(52, 152, 219); color: white; border-radius: 4px; }
        a.delete { background: rgb(231, 76, 60); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid rgb(222, 226, 230); padding: 12px; text-align: left; }
        th { background-color: rgb(241, 196, 15); color: rgb(33, 37, 41); }
    </style>
</head>
<body>
    <h2>Sample CRUD Application</h2>
    <a href="create.php">+ Add New Record</a>
    <br><br>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="delete" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>