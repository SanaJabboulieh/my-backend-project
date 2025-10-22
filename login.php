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
        <h2>LogIn</h2>
    </header>

    <div class="container mt-4 ">
        <?php
        if (isset($_POST["login"])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $errores = array();
            $sql = "SELECT * FROM users WHERE email='$email'";
            $result = $conn->query($sql);

            if ($email == "" || empty($email) || $password == "" || empty($password)) {
                $errores[] = "Please fill all fields ";
            }
            if ($result->num_rows == 0) {
                $errores[] = "Invalid email or password";
            } elseif (empty($errores)) {
                $user = $result->fetch_assoc();
                if (!password_verify($password, $user['password'])) {
                    $errores[] = "Invalid email or password";
                } else {
                    header("Location: index.php");
                    exit();
                    // session_start();
                    // // $_SESSION['user_id'] = $user['id'];
                    // $_SESSION['user_name'] = $user['name'];
                    // $_SESSION['last-activity'] = time();
                    // $_SESSION['timeout'] = 2000;
                    // if (isset($_GET['error'])) {
                    //     echo "<div class='d-flex justify-content-between alert alert-danger' role='alert'><strong>" . htmlspecialchars($_GET['error']) . "</strong></div>";
                    // }
                }
                if (!empty($errores)) {
                    foreach ($errores as $error) {
                        echo '<div class="alert alert-danger" role="alert">' . $error . '</div>';
                    }
                }
            }
        }
        ?>
        <form action="login.php" method="POST" class="d-flex flex-column gap-3" style="max-width: 600px; margin: auto; border: 1px solid #ccc; padding: 20px; border-radius: 5px;">

            <div class="form-group row">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" name="email" id="exampleInputEmail1" placeholder="Enter email">
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
            </div>
            <div class="form-group row">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" name="password" id="exampleInputPassword1" placeholder="Password">
            </div>
            <br>
            <button type="submit" name="login" class="btn btn-primary">Log In</button>
        </form>
    </div>
</body>

</html>