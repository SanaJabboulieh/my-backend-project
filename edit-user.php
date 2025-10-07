<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    include 'dbcon.php';
    $sql = "SELECT * FROM students WHERE id=$id";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
} else {
    header("Location: index.php?error=invalid id");
}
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
        <h2>CRUD Application with PHP and MySQL</h2>
    </header>
    <div class="container mt-4 ">
        <form method="POST" action="update-user.php">
            <div class="mb-3">
                <label for="firstName" class="form-label">First Name</label>
                <input type="text" class="form-control" id="firstName" name="firstName" value="<?php echo htmlspecialchars($user['fisrtName']); ?>">
            </div>
            <div class="mb-3">
                <label for="lastName" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="lastName" name="lastName" value="<?php echo htmlspecialchars($user['lastName']); ?>">
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input type="number" class="form-control" id="age" name="age" value="<?php echo htmlspecialchars($user['age']); ?>">
            </div>
            <div class="mb-3">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
            </div>
            <div class="modal-footer">
                <button name="submit-button" type="submit" class="btn btn-primary">send</button>
            </div>
        </form>
    </div>
</body>

</html>