<?php
$nama = $_POST['nama'];
$tanggal_lahir = $_POST['tanggal_lahir'];

$bulan = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];

$tanggal = date("d", strtotime($tanggal_lahir));
$nomor_bulan = (int) date("m", strtotime($tanggal_lahir));
$tahun = date("Y", strtotime($tanggal_lahir));

$tanggal_indonesia = (int)$tanggal . " " .
                     $bulan[$nomor_bulan] . " " . $tahun;

if (isset($_POST['hobi'])) {
    $hobi = implode(", ", $_POST['hobi']);
} else {
    $hobi = "Tidak ada hobi yang dipilih";
}

$nama = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
$tanggal_indonesia = htmlspecialchars($tanggal_indonesia, ENT_QUOTES, 'UTF-8');
$hobi = htmlspecialchars($hobi, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data Diri</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f5, #fce1ec);
            color: #75465a;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            border: 1px solid #f8d5e3;
            box-shadow: 0 8px 25px rgba(201, 107, 150, 0.15);
        }

        h2 {
            color: #c96b96;
            font-size: 26px;
            margin-top: 0;
            padding-bottom: 18px;
            border-bottom: 1px solid #f5dce7;
        }

        .subtitle {
            font-size: 13px;
            color: #b98a9e;
            margin-bottom: 30px;
        }

        .data {
            display: grid;
            grid-template-columns: 125px 1fr;
            gap: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.6;
        }

        .data strong {
            color: #bd6c91;
        }

        .data span {
            color: #755267;
            overflow-wrap: anywhere;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #fff0f5;
            color: #c96b96;
            border-radius: 8px;
            font-size: 13px;
            text-decoration: none;
            transition: 0.3s;
        }

        a:hover {
            background: #f8d5e3;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Tampilan Data Anda</h2>
        <p class="subtitle">Your personal information</p>

        <div class="data">
            <strong>Nama Lengkap:</strong>
            <span><?php echo $nama; ?></span>
        </div>

        <div class="data">
            <strong>Tanggal Lahir:</strong>
            <span><?php echo $tanggal_indonesia; ?></span>
        </div>

        <div class="data">
            <strong>Hobi:</strong>
            <span><?php echo $hobi; ?></span>
        </div>

        <a href="form_data_diri.html">
            &laquo; Kembali ke Form
        </a>

    </div>

</body>
</html>
