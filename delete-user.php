<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include 'dbcon.php';
    $sql = "DELETE FROM students WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?message=User deleted successfully");
    } else {
        header("Location: index.php?error=Error deleting record: " . $conn->error);
    }
} else {
    header("Location: index.php?error=Invalid user ID");
}
