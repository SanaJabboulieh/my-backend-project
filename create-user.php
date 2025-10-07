<?php
if (isset($_POST['submit-button'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $age = $_POST['age'];
    include 'dbcon.php';
    if ($firstName == "" || empty($firstName) || $lastName == "" || empty($lastName) || $age == "" || empty($age)) {
        header("Location: index.php?error=please fill all fields");
        exit();
    } else {
        $sql = "INSERT INTO students (fisrtName, lastName, age) VALUES ('$firstName', '$lastName', $age)";
        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
            header("Location: index.php?message=User created successfully");
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
