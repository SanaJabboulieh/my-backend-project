<?php
include 'dbcon.php';

?>
<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>CRUD</title>
</head>

<body>
    <header>
        <h2>Registration</h2>
    </header>

    <div class="container mt-4 ">
        <?php
        if (isset($_POST['register'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $sql = "SELECT * FROM users WHERE email='$email'";
            $result = $conn->query($sql);
            // initialize the errors array
            $errores = array();
            if ($name == "" || empty($name) || $email == "" || empty($email) || $password == "" || empty($password) || $confirm_password == "" || empty($confirm_password)) {
                $errores[] = "Please fill 
                all fields ";
                // echo "<div class='d-flex justify-content-between alert alert-danger' role='alert'><strong>Please fill 
                // all fields</strong></div>";
            }
            if ($confirm_password != $password) {
                $errores[] = "Passwords do not match";
                // echo "<div class='d-flex justify-content-between alert alert-danger' role='alert'><strong>Passwords do not match</strong></div>";
            }
            if ($result->num_rows > 0) {
                $errores[] = "Email already exists";
                //echo "<div class='d-flex justify-content-between alert alert-danger' role='alert'><strong>Email already exists</strong></div>";
            }
            if (strlen($password) < 6) {
                $errores[] = "Password must be at least 6 characters long";
                //echo "<div class='d-flex justify-content-between alert alert-danger' role='alert'><strong>Password must be at least 6 characters long</strong></div>";
            }
            if (empty($errores)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";
                if ($conn->query($sql) === TRUE) {
                    header("Location: login.php?message=Registration successful");
                } else {
                    echo "<div class='d-flex justify-content-between alert alert-danger' role='alert'><strong>Registration failed</strong></div>";
                }
            } else {

                foreach ($errores as $error) {
                    echo "<div class='d-flex justify-content-between alert alert-danger' role='alert'><strong>" . $error . "</strong></div>";
                }
            }
        }
        ?>
        <form action="registeration.php" method="POST" class="d-flex flex-column gap-3" style="max-width: 600px; margin: auto; border: 1px solid #ccc; padding: 20px; border-radius: 5px;">
            <div class="form-group row">
                <label for="exampleInputName" class="col-sm-6 col-form-label">Name</label>
                <input type="text" class="form-control" name="name" id="exampleInputName" placeholder="Enter name">
            </div>
            <div class="form-group row">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" name="email" id="exampleInputEmail1" placeholder="Enter email">
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
            </div>
            <div class="form-group row">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" name="password" id="exampleInputPassword1" placeholder="Password">
            </div>
            <div class="form-group row">
                <label for="exampleInputPassword2">Password confirmation</label>
                <input type="password" class="form-control" name="confirm_password" id="exampleInputPassword2" placeholder="Password confirmation">
            </div>
            <br>
            <button type="submit" name="register" class="btn btn-primary">Register</button>
            <p>I already have an account <a href="login.php">login</a></p>
        </form>

    </div>
</body>

</html>