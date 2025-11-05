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
<html>

<head>
    <title>CRUD Example</title>
</head>

<body>
    <h2>Tabel Anggota</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>nama</th>
            <th>Email</th>
        </tr>
        <?php

        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM user";
        $result = $conn->query($sql);

        while ($row = $result->fetch_array(MYSQLI_NUM)) {
            echo "<tr>";
            echo "<td>" . $row[0];
            echo "<td>" . $row[1] . "</td>";
            echo "<td>" . $row[2] . "</td>";
            echo "<td> <a href='halaman-edit.php?id=" . $row[0] . "'>Edit</a> </td>";
            echo "<td> <a href='controller.php?delete=&id=" . $row[0] . "' onclick='return confirm(\"Yakin ingin hapus data?\")'>Hapus</a> </td>";
            echo "</tr>";
        }

        $conn->close();
        ?>

    </table>

    <h2>Buat User Baru</h2>
    <form action="controller.php" method="post">
        ID: <input type="text" name="id"><br>
        Nama: <input type="text" name="nama"><br>
        Email: <input type="text" name="email"><br>
        <input type="submit" name="bikin" value="Create">
    </form>
</body>

</html>