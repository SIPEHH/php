<?php
require(__DIR__ . "/koneksi.php");


$sql = "SELECT * FROM mahasiswabaru ORDER BY id DESC";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style-dashboard.css">

</head>
<body>
    <div class="navbar-gw">
        <div class="nav-img">
            <img src="speda.jpeg" alt="Logo">
        </div>
        <div class="navlink">
            <a href="dashboard.php">Speda</a>
            <a href="dashboard.php" style="color : gray">Home</a>
            <a href="create.php" >Tambah Mahasiswa</a>
        </div>
    </div>
    <div class="container">
      <h2>Daftar Mahasiswa</h2>
      <div>
        <input type="text" name="cari" id="cari" placeholder="Cari Mahasiswa" required>
        <button type="submit" class="btn-search">cari</button>
      </div>
      <table class="table table-dark table-striped-columns">
        <thead>
          <tr>
            <th scope="col">No</th>
            <th scope="col">NIM</th>
            <th scope="col">Nama</th>
            <th scope="col">Jenis Kelamin</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
              <tr>
                <th scope="row"><?= $no++ ?></th>
                <td><?= htmlspecialchars($row['nim']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                <td>
                  <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Update</a>
                  <a href="delete.php?id=<?= $row['id'] ?>" 
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus data ini?');">
                    Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="no-data">Belum ada data mahasiswa.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <script>
document.querySelector(".btn-search").addEventListener("click", function() {
  const input = document.getElementById("cari").value.toLowerCase().trim();
  const rows = document.querySelectorAll("table tbody tr");
  let found = false;

 
  const existingNoData = document.getElementById("noDataRow");
  if (existingNoData) existingNoData.remove();

  rows.forEach(row => {
    const namaCell = row.querySelector("td:nth-child(3)");
    if (!namaCell) return;

    const nama = namaCell.textContent.toLowerCase();
    if (nama.includes(input) || input === "") {
      row.style.display = "";
      found = true;
    } else {
      row.style.display = "none";
    }
  });

  
  if (!found && input !== "") {
    const tbody = document.querySelector("table tbody");
    const newRow = document.createElement("tr");
    newRow.id = "noDataRow";
    const td = document.createElement("td");
    td.colSpan = 5;
    td.classList.add("no-data");
    td.textContent = "Nama mahasiswa tidak tersedia.";
    newRow.appendChild(td);
    tbody.appendChild(newRow);
  }
});
</script>

</body>
</html>
