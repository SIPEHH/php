<?php
require(__DIR__ . "/koneksi.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM mahasiswabaru WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: dashboard.php?status=deleted");
        exit;
    } else {
        echo "Gagal menghapus data: " . $connection->error;
    }

    $stmt->close();
} else {
    echo "ID tidak ditemukan!";
}

$connection->close();
?>
