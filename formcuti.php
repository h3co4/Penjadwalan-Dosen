<?php
include_once("koneksi.php");
include_once("function.php");
include 'db_connect.php';
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_pegawai = mysqli_real_escape_string($conn, $_POST['nama_pegawai']);
    $tgl_surat = date('Y-m-d');
    $tempat = isset($_POST['tempat']) ? mysqli_real_escape_string($conn, $_POST['tempat']) : null;
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tgl_mulai = mysqli_real_escape_string($conn, $_POST['tanggal_mulai']);
    $tgl_selesai = mysqli_real_escape_string($conn, $_POST['tanggal_selesai']);
    $jam_mulai = isset($_POST['jam_mulai']) ? mysqli_real_escape_string($conn, $_POST['jam_mulai']) : null;
    $jam_selesai = isset($_POST['jam_selesai']) ? mysqli_real_escape_string($conn, $_POST['jam_selesai']) : null;
    $anggaran = isset($_POST['anggaran']) ? mysqli_real_escape_string($conn, $_POST['anggaran']) : null;
    $ttd = isset($_POST['ttd']) ? mysqli_real_escape_string($conn, $_POST['ttd']) : null;
    $ppk = isset($_POST['ppk']) ? mysqli_real_escape_string($conn, $_POST['ppk']) : null;
    $date_created = date('Y-m-d H:i:s');
    $updater = 'Admin';

    // Validasi tanggal selesai harus lebih besar atau sama dengan tanggal mulai
    if ($tgl_selesai < $tgl_mulai) {
        echo "<div class='alert alert-danger'>Tanggal selesai tidak boleh lebih kecil dari tanggal mulai.</div>";
    } else {
        // Query untuk menyimpan data ke tabel surat
        $query = "INSERT INTO surat (nama_pegawai, tgl_surat, tempat, deskripsi, tgl_mulai, tgl_selesai, jam_mulai, jam_selesai, anggaran, ttd, ppk, date_created, updater)
                  VALUES ('$nama_pegawai', '$tgl_surat', '$tempat', '$deskripsi', '$tgl_mulai', '$tgl_selesai', '$jam_mulai', '$jam_selesai', '$anggaran', '$ttd', '$ppk', '$date_created', '$updater')";

        if ($conn->query($query) === TRUE) {
            echo "<div class='alert alert-success'>Data berhasil disimpan.</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . $query . "<br>" . $conn->error . "</div>";
        }
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/kemenperin.png" type="image/jpeg">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/css/bootstrap-timepicker.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <title>Tambah Data Surat Tugas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e9f5ff;
            margin: 0;
            padding: 20px;
        }

        .container {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .full-width-container {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            width: 100%;
        }

        h3, h2 {
            color: #007bff;
            margin-top: 0;
            font-size: 1.5rem;
            text-align: center;
        }

        nav {
            margin-bottom: 15px;
            text-align: center;
        }

        nav a {
            text-decoration: none;
            color: #007bff;
            margin: 0 5px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        nav a:hover {
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background-color: #f9f9f9;
            font-size: 0.9rem;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="date"], select {
            width: calc(100% - 20px);
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 0.85rem;
        }

        .pilih-pegawai {
            font-size: 0.8rem;
            color: blue;
            text-decoration: none;
            margin-left: 5px;
        }

        .pilih-pegawai:hover {
            text-decoration: underline;
        }

        .btn {
            background-color: #007bff;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            font-size: 0.9rem;
            width: 100%;
        }

        .btn:hover {
            background-color: #0056b3;
        }
        .alert {
    padding: 15px;
    margin: 20px 0;
    border: 1px solid transparent;
    border-radius: 5px;
    font-size: 16px;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
}

    </style>
</head>
<body>
    <div class="full-width-container">
        <h3>Tabel Data Surat Tugas</h3>
        <table id="tabel-surat-tugas">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pegawai</th>
                    <th>Jenis Kegiatan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
            <?php
include 'db_connect.php';

$query = "SELECT id_surat, nama_pegawai, deskripsi, tgl_mulai, tgl_selesai FROM surat";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $no = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . htmlspecialchars($row['nama_pegawai']) . "</td>";
        echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
        echo "<td>" . htmlspecialchars($row['tgl_mulai']) . "</td>";
        echo "<td>" . htmlspecialchars($row['tgl_selesai']) . "</td>";
        echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6'>Tidak ada data.</td></tr>";
}

$conn->close();
?>

            </tbody>
        </table>
    </div>

    <div class="container">
        <h2>Input Data Surat Tugas</h2>
        <form method="POST">
        <div class="form-group">
            <label for="nip">Identitas Pegawai</label>
            <input type="text" id="term" placeholder="Cari Pegawai...." class="form-control" name="nama_pegawai">
        </div>
        <div class="form-group">
            <label for="kegiatan">Kegiatan</label>
            <select id="kegiatan" name="kegiatan" onchange="JenisSurat()">
                <option value="" selected disabled>-- Pilih Jenis Kegiatan --</option>
                <option value="Cuti">Cuti</option>
                <option value="Tugas Luar">Tugas Luar</option>
                <option value="Dinas Luar">Dinas Luar</option>
            </select>
        </div>
        <div class="form-group" id="tempat-div" style="display: none;">
            <label for="tempat">Tempat</label>
            <input type="text" id="tempat" name="tempat">
        </div>
        <div class="form-group" id="perkiraan-waktu-div" style="display: none;">
            <label for="perkiraan-waktu">Perkiraan Waktu</label>
            <div class="input-group">
                <input type="text" name="jam_mulai" class="form-control bs-timepicker" required>
                <div class="input-group-append">
                    <span class="input-group-text">s/d</span>
                </div>
                <input type="text" name="jam_selesai" class="form-control bs-timepicker" required>
            </div>
        </div>
        
        <div class="form-group" id="anggaran-div" style="display: none;">
            <label for="anggaran">Anggaran</label>
            <select type="text" id="anggaran" name="anggaran">
            <option disabled selected>-- Pilih Anggaran --</option>
			  <?php
                $q = mysqli_query($koneksi, "SELECT * FROM kode_pagu");
                while ($row1 = mysqli_fetch_assoc($q)) { ?>
				<option value="<?= $row1['id']; ?>"><?= $row1['nama']; ?></option>
              <?php } ?>
            </select>
        </div>
        <div class="form-group" id="pejabat-penanda-tangan-div" style="display: none;">
            <label for="pejabat-penanda-tangan">Pejabat Penanda Tangan</label>
            <input type="text" name="ttd" id="term1" placeholder="Cari Pegawai...." class="form-control">
        </div>
        <div class="form-group" id="ppk-div" style="display: none;">
            <label for="ppk">PPK</label>
            <input type="text" name="ppk" id="term2" placeholder="Cari Pegawai...." class="form-control">
        </div>

        <div class="form-group">
            <label for="tanggal_mulai">Tanggal Mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai">
        </div>

        <div class="form-group">
            <label for="tanggal_selesai">Tanggal Selesai</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai">
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <input type="text" id="deskripsi" name="deskripsi">
        </div>
        <button class="btn" onclick="">Simpan</button>
        <!-- Form di dashboard.php -->
<form id="form-beranda" action="submit.php" method="post">
    <!-- Form fields -->
</form>
<a class="btn" href="beranda.php#form-beranda">Kembali</a>

        </form>
    </div>
       <script>
        function JenisSurat() {
            const jenisKegiatan = document.getElementById('kegiatan').value;
            const fields = [
                'tempat-div', 'perkiraan-waktu-div', 
                'anggaran-div', 'pejabat-penanda-tangan-div', 'ppk-div'
            ];

            fields.forEach(field => {
                document.getElementById(field).style.display = 'none';
            });

            if (jenisKegiatan === 'Dinas Luar' || jenisKegiatan === 'Tugas Luar') {
                document.getElementById('tempat-div').style.display = 'block';
                document.getElementById('perkiraan-waktu-div').style.display = 'block';
                document.getElementById('anggaran-div').style.display = 'block';
                document.getElementById('pejabat-penanda-tangan-div').style.display = 'block';
                document.getElementById('ppk-div').style.display = 'block';
            }
        }
    </script>
     <!-- jQuery -->
     <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    
    <!-- Bootstrap Timepicker JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.min.js"></script>

    <!-- jQuery UI for Autocomplete -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- jQuery UI -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2({
            dropdownAutoWidth: true
        });
    });
</script>
<script>
        $(document).ready(function() {
            // Inisialisasi autocomplete untuk pejabat penanda tangan
            $("#term").autocomplete({
                source: 'db-search.php',
                minLength: 1, // Minimal karakter yang harus diketik sebelum pencarian
                select: function(event, ui) {
                    // Aksi saat item dipilih
                    $(this).val(ui.item.label); return false;
                }
            });

            // Inisialisasi autocomplete untuk PPK
            $("#term1").autocomplete({
                source: 'db-search.php',
                minLength: 1, // Minimal karakter yang harus diketik sebelum pencarian
                select: function(event, ui) {
                    // Aksi saat item dipilih
                    $(this).val(ui.item.label);
                    return false;
                }
            });

            // Inisialisasi autocomplete untuk NIP
            $("#term2").autocomplete({
                source: 'db-search.php',
                minLength: 1, // Minimal karakter yang harus diketik sebelum pencarian
                select: function(event, ui) {
                    // Aksi saat item dipilih
                    $(this).val(ui.item.label);
                    return false;
                }
            });
        });
    </script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous"></script>
<script>
    <?php

    toastr_show();

    ?>
</script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    
    <!-- Bootstrap Timepicker JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.bs-timepicker').timepicker({
                showMeridian: false // jika Anda ingin menggunakan format 24 jam
            });
        });
    </script>
</body>
</html>
