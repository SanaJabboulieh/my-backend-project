<?php
define('db_name', 'crud');
define('db_host', 'localhost');
define('db_user', 'root');
define('db_pass', '');
$conn = mysqli_connect(db_host, db_user, db_pass, db_name);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
