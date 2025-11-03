<?php

if (strtolower($_SERVER["REQUEST_METHOD"])== "post") {
    
require(__DIR__ . "/koneksi.php");

$id = $_POST["id"];
$nim = $_POST["nim"];
$nama =$_POST["nama"];
$jenis_kelamin = $_POST["jenis_kelamin"];
$created_at = $_POST["created_at"];

$sql = "INSERT INTO mahasiswa(nim, nama) values(?, ?)";

$stmt = $connection->prepare($sql);

$stmt->bind_param('ss', $nim,$nama);

if ($stmt->execute()) {
    echo " Data berhasil ditambah bang";
}else {
    echo " Data gagal ditambah bang ";
}

$stmt->close();
$connection->close();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    .navbar-gw {
        background-color: #1f2937;
        height: 60px;
        width: 100%;
        display: flex;
        align-items: center;
    }

    .navbar-gw .nav-img {
        /* width: 75px; */
        margin-left: 90px;
        /* height: 25px; */
        /* background-color: white; */
    }

    .navbar-gw .nav-img img {
        width: 40px;
        height: 40px;
    }

    .navbar-gw .navlink {
        margin-left: 5px;
        padding-left: 10px;
        /* background-color: aqua; */
    }

    .navbar-gw .navlink a {
        /* color: white; */
        text-decoration: none;
    }
    .content-gw{
        margin: 50px 0px 0px 90px
    }
    .content-gw .content-form input{
        width: 500px;
        height: 20px;
        border:  1px solid gray;
        padding: 5px;
        border-radius: 8px 8px 8px 8px;
    }
</style>

<body>
    <div class="navbar-gw">
        <div class="nav-img">
            <img src="speda.jpeg" alt="">
        </div>
        <div class="navlink">
            <a href="index.php" style="color: white;">Speda</a>
            <a href="index.php" style="color: gray;">Home</a>
            <a href="tambah.php" style="color: white;">Tambah Mahasiswa</a>
        </div>
    </div>

    <div class="content-gw">
        <h2>Tambah Mahasiswa</h2>
        <div class="content-form">
        <form action="tambah.php" method="POST">
            <label for="NIM">NIM</label><br>
            <input type="number" name="nim" id="nim"><br>
            <label for="nama">Nama</label><br>
            <input type="text" name="nama" id="nama"><br>
            <div>
            <label for="JK">Jenis Kelamin</label><br>
            <input type="radio" name="jenis_kelamin" value="Laki-Laki"> Laki-Laki <br>
            <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan <br>
            <button type="submit" class="btn btn-primary">Submit</button> 
            </div>
        </form>
        </div>
    </div>

</body>

<script>
</script>

</html>