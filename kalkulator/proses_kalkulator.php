<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
	$a = $_GET['angka1'];
	$b = $_GET['angka2'];
    

    $hasil = $a + $b;
    

    $angka1_tampil = $a;
    $angka2_tampil = $b;
    $HASIL_tampil = $hasil;
} else {
    header("Location: kalkulator.php");
    exit();
}

echo "<!DOCTYPE html>
<html>
<head>
    <title>Hasil Kalkulator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            flex-direction: column; 
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }
        h2 {
            color: #28a745;
            margin-bottom: 20px;
        }
        .detail-perhitungan {
            text-align: left; 
            margin-bottom: 20px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .detail-perhitungan p {
            font-size: 16px;
            margin: 5px 0;
            color: #555;
        }
        .hasil-akhir {
            font-size: 30px; 
            font-weight: bold;
            color: #dc3545;
            margin-top: 15px;
            padding: 10px;
            border: 3px solid #dc3545;
            border-radius: 8px;
            display: inline-block;
        }
        .kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .kembali:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h2>✅ Hasil Perhitungan</h2>
        
        <div class='detail-perhitungan'>
            <p>Angka Pertama: <strong><?php echo $angka1_tampil; ?></strong></p>
            <p>Angka Kedua: <strong><?php echo $angka2_tampil; ?></strong></p>
        </div>
        
        <div class='hasil-akhir'>
            = <?php echo $hasil_tampil; ?>
        </div>

    </div>
    <a href='kalkulator.php' class='kembali'>Hitung Lagi</a>
</body>
</html>";