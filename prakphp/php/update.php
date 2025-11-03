<?php
require(__DIR__ . "/koneksi.php");

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = $_GET['id'];


$sql = "SELECT * FROM mahasiswabaru WHERE id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Data tidak ditemukan!";
    exit;
}

$data = $result->fetch_assoc();


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim = $_POST["nim"];
    $nama = $_POST["nama"];
    $jenis_kelamin = $_POST["jenis_kelamin"];

    $sql_update = "UPDATE mahasiswabaru SET nim = ?, nama = ?, jenis_kelamin = ? WHERE id = ?";
    $stmt_update = $connection->prepare($sql_update);
    $stmt_update->bind_param("sssi", $nim, $nama, $jenis_kelamin, $id);

    if ($stmt_update->execute()) {
        header("Location: dashboard.php?status=updated");
        exit;
    } else {
        echo "Gagal mengupdate data: " . $connection->error;
    }

    $stmt_update->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar-gw">
        <div class="nav-img">
            <img src="speda.jpeg" alt="Logo">
        </div>
        <div class="navlink">
            <a href="dashboard.php">Speda</a>
            <a href="dashboard.php" style="color: gray;">Home</a>
            <a href="create.php">Tambah Mahasiswa</a>
        </div>
    </div>

<div class="content-gw">
  <h2>Update Mahasiswa</h2>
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
