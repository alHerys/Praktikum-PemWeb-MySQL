<?php

$servernama = "localhost";
$usernama = "root";
$password = "";
$database = "db_servis";

$conn = new mysqli($servernama, $usernama, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Edit</title>
</head>
<body>
    <h2>Edit User</h2>
    <form action="controller.php" method="post">
        <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>"><br>
        Nama: <input type="text" name="nama"><br>
        Email: <input type="text" name="email"><br>
        <input type="submit" name="update" value="Update">
    </form>
</body>
</html>