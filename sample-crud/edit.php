<?php
include 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM items WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if (!empty($name)) {
        $query = "UPDATE items SET name='$name', description='$description' WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Record</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: rgb(33, 37, 41); }
        input, textarea { width: 100%; padding: 8px; margin: 8px 0 16px 0; border: 1px solid rgb(200, 200, 200); border-radius: 4px; }
        button { padding: 10px 15px; background: rgb(241, 196, 15); color: rgb(33, 37, 41); border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        a { color: rgb(52, 152, 219); text-decoration: none; }
    </style>
</head>
<body>
    <h2>Edit Record</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
        
        <label>Description:</label>
        <textarea name="description" rows="4"><?php echo htmlspecialchars($row['description']); ?></textarea>
        
        <button type="submit">Update Record</button>
    </form>
    <br>
    <a href="index.php">Back to Dashboard</a>
</body>
</html>