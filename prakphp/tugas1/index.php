<?php



?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Speda - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="navbar-gw">
    <div class="nav-img">
      <img src="speda.jpeg" alt="">
    </div>
    <div class="navlink">
      <a href="index.php" style="color: white;">Speda</a>
      <a href="index.php" style="color: white;">Home</a>
      <a href="tambah.php" style="color:gray;">Tambah Mahasiswa</a>
    </div>
  </div>

  <div class="container mt-4">
    <h2>Daftar Mahasiswa</h2>
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari mahasiswa...">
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
        <tr>
          <th scope="row">1</th>
          <td>123250001</td>
          <td>shafa cantik</td>
          <td>Perempuan</td>
          <td>
            <button type="button" class="btn btn-primary">Update</button>
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete-modal">Delete</button>
          </td>
        </tr>
        <tr>
          <th scope="row">2</th>
          <td>123250001</td>
          <td>shafa cantik</td>
          <td>Perempuan</td>
          <td>
            <button type="button" class="btn btn-primary">Update</button>
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete-modal">Delete</button>
          </td>
        </tr>
        <tr>
          <th scope="row">3</th>
          <td>123250001</td>
          <td>shafa cantik</td>
          <td>Perempuan</td>
          <td>
            <button type="button" class="btn btn-primary">Update</button>
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete-modal">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll("#mahasiswaTable tr");
      rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
      });
    });
    document.querySelectorAll(".deleteBtn").forEach(button => {
      button.addEventListener("click", function () {
        this.closest("tr").remove();
      });
    });
  </script>
  <div class="modal" tabindex="-1" id="delete-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Hapus data</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Apakah anda yakin ingin menghapus data mahasiswa</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger">Delete</button>
        </div>
      </div>
    </div>
  </div>
</body>
</html> 