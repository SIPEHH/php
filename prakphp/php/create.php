<?php
if (strtolower($_SERVER["REQUEST_METHOD"]) == "post") {
    require(__DIR__ . "/koneksi.php");

    $nim = $_POST["nim"];
    $nama = $_POST["nama"];
    $jenis_kelamin = $_POST["jenis_kelamin"];

    $sql = "INSERT INTO mahasiswabaru (nim, nama, jenis_kelamin) VALUES (?, ?, ?)";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param('sss', $nim, $nama, $jenis_kelamin);

    if ($stmt->execute()) {
        header("Location: dashboard.php?status=created");
        exit;
    } else {
        echo "Data gagal ditambah: " . $stmt->error;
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
   <link rel="stylesheet" href="style.css">
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="navbar-gw">
        <div class="nav-img">
            <img src="speda.jpeg" alt="Logo">
        </div>
        <div class="navlink">
            <a href="dashboard.php">Speda</a>
            <a href="dashboard.php">Home</a>
            <a href="create.php" style="color: gray;">Tambah Mahasiswa</a>
        </div>
    </div>

    <div class="content-gw">
  <h2>Tambah Mahasiswa</h2>
  <form action="" method="post" class="content-form">
      <label for="nim">NIM</label>
      <input type="text" name="nim" id="nim" placeholder="Masukan NIM mahasiswa" required>

      <label for="nama">Nama</label>
      <input type="text" name="nama" id="nama" placeholder="Masukan Nama mahasiswa" required>

      <label>Jenis Kelamin</label>
      <div class="radio-group">
          <label><input type="radio" name="jenis_kelamin" value="Laki-Laki" required> Laki-laki</label>
          <label><input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan</label>
      </div>

      <button type="submit" class="btn-submit">Submit</button>
  </form>
</div>

</body>
</html>
