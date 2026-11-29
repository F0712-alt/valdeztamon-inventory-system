<?php
include 'db.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $id = intval($id);
    mysqli_query($conn, "DELETE FROM items WHERE id = $id");
}

header("Location: index.php");
exit();
?>