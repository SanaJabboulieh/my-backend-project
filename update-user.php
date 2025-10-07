<?php
if (isset($_POST['submit-button'])) {
    $id = $_POST['id'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $age = $_POST['age'];
    include 'dbcon.php';
    if ($firstName == "" || empty($firstName) || $lastName == "" || empty($lastName) || $age == "" || empty($age)) {
        header("Location: edit-user.php?id=$id&error=please fill all fields");
        exit();
    } else {
        $sql = "UPDATE students SET fisrtName='$firstName', lastName='$lastName', age=$age WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully";
            header("Location: index.php?message=User updated successfully");
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
} else {
    header("Location: index.php");
}
