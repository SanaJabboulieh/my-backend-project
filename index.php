<?php
include 'dbcon.php'; ?>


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
        <h2>CRUD Application with PHP and MySQL</h2>
    </header>



    <div class="container mt-4 ">

        <?php
        if (isset($_GET['error'])) {

            echo "<div class='d-flex justify-content-between alert alert-danger' role='alert'><strong>" . htmlspecialchars($_GET['error']) . "</strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>
            </button>
            </div>";
        }
        if (isset($_GET['message'])) {
            echo "<div class='d-flex justify-content-between alert alert-success' role='alert'><strong>" . htmlspecialchars($_GET['message']) . "</strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>
            </button>
            </div>";
        }
        if (isset($_GET['success'])) {
            echo "<div class='d-flex justify-content-between alert alert-success' role='alert'><strong>" . htmlspecialchars($_GET['success']) . "</strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>
            </button>
            </div>";
        }
        // if (!isset($_SESSION['user_name'])) {
        //     header("Location: login.php?error=Please login first");
        //     exit();
        // }
        // if (time() - $_SESSION['last-activity'] > $_SESSION['timeout']) {
        //     session_unset();
        //     session_destroy();
        //     header("Location: login.php?error=Session timed out. Please login again.");
        //     exit();
        // } else {
        //     $_SESSION['last-activity'] = time();
        // }
        ?>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end m-4 ">
            <button class="btn btn-primary me-md-2" type="button" data-bs-toggle="modal" data-bs-target="#createUserModal">Create user</button>
        </div>
        <table class="table table-striped table-hover ">
            <thead>
                <tr class="table-primary">
                    <th scope="col">id</th>
                    <th scope="col">Firstname</th>
                    <th scope="col">Lastname</th>
                    <th scope="col">age</th>
                    <th scope="col">Edit</th>
                    <th scope="col">Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM students";
                $result = $conn->query($sql);
                if ($result === false) {
                    // show a friendly message inside the table when the query fails
                ?>
                    <tr>
                        <td colspan="4" class="text-danger">Database error: <?php echo htmlspecialchars($conn->error); ?></td>
                    </tr>
                    <?php
                } else {
                    while ($row = $result->fetch_assoc()) {
                    ?>

                        <tr class="table-secondary">
                            <th scope="row"><?php echo $row['id']; ?></th>
                            <td><?php echo $row['fisrtName']; ?></td>
                            <td><?php echo $row['lastName']; ?></td>
                            <td><?php echo $row['age']; ?></td>
                            <td><a href="edit-user.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a></td>
                            <td><a href="delete-user.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a></td>
                        </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>

    </div>
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalLabel">Create user</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="create-user.php">
                        <div class="mb-3">
                            <label for="firstName" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="firstName" name="firstName">
                        </div>
                        <div class="mb-3">
                            <label for="lastName" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="lastName" name="lastName">
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" class="form-control" id="age" name="age">
                        </div>
                        <div class="modal-footer">
                            <button name="submit-button" type="submit" class="btn btn-primary">send</button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"> </script>

</html>