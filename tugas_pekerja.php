<?php
$conn = new mysqli("localhost", "root", "", "pusat_islam");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

# UPDATE DATA
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama1 = $_POST['nama1'];
    $nama2 = $_POST['nama2'];
    $nama3 = $_POST['nama3'];
    $nama4 = $_POST['nama4'];

    $sql = "UPDATE tugas_pekerja 
            SET nama1='$nama1', nama2='$nama2', nama3='$nama3', nama4='$nama4'
            WHERE id=$id";

    $conn->query($sql);
}

# GET DATA
$result = $conn->query("SELECT * FROM tugas_pekerja ORDER BY tarikh ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadual Tugas Iftar</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background: #2c3e50;
            color: white;
        }
        input {
            width: 90%;
            padding: 5px;
            text-align: center;
        }
        button {
            padding: 6px 10px;
            background: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #219150;
        }
    </style>
</head>
<body>

<h2>Jadual Petugas Pemantau Iftar Ramadan</h2>

<table>
<tr>
    <th>Date</th>
    <th>Days</th>
    <th>Staff 1</th>
    <th>Staff 2</th>
    <th>Staff 3</th>
    <th>Staff 4</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<form method="POST">
    <td>
        <?php echo $row['tarikh']; ?>
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    </td>
    <td><?php echo $row['hari']; ?></td>

    <td><input type="text" name="nama1" value="<?php echo $row['nama1']; ?>"></td>
    <td><input type="text" name="nama2" value="<?php echo $row['nama2']; ?>"></td>
    <td><input type="text" name="nama3" value="<?php echo $row['nama3']; ?>"></td>
    <td><input type="text" name="nama4" value="<?php echo $row['nama4']; ?>"></td>

    <td>
        <button type="submit" name="update">Update</button>
    </td>
</form>
</tr>
<?php } ?>

</table>

</body>
</html>