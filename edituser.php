<?php
include_once("koneksi.php");
include_once("function.php");
// Mulai session
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    // Jika tidak login, arahkan ke halaman login
    header("Location: login.php");
    exit();
}

// Nama pengguna yang login (opsional, jika disimpan di session)
$username = $_SESSION['username'];

if ($_SESSION['level'] <> "Admin") {
    toastr_set("error", "Anda tidak dapat mengakses halaman ini");
    redirect("beranda.php");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <style>
        /* Styling CSS tetap sama seperti sebelumnya */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        .container {
            width: 60%;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            color: #333;
            text-align: center;
        }

        h2 {
            margin-top: 10px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        input:focus, select:focus {
            border-color: #007bff;
            outline: none;
        }

        .form-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            font-size: 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button#backButton {
            background-color: #6c757d;
            color: #fff;
        }

        button#backButton:hover {
            background-color: #5a6268;
        }

        button[type="submit"] {
            background-color: #007bff;
            color: #fff;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Detail User</h1>
        <h2>Edit Data User</h2>
        <form method="POST" id="userForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Isikan dengan NIP" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Isi Password" required>
            </div>
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="nama" placeholder="Isi Nama" id="name" required>
            </div>
            <div class="form-group">
                <label for="jabatan">Jabatan</label>
                <input type="text" name="jabatan"  placeholder="Isi Jabatan" id="jabatan" required>
            </div>
            <div class="form-group">
                <label for="level">Level</label>
                <select name="level" id="level" required>
                    <option value="" selected disabled>-- Pilih Hak Akses --</option>
                    <option value="User">User</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
            <div class="form-buttons">
                <button type="button" id="backButton">Back</button>
                <button type="submit">Simpan</button>
            </div>
        </form>
        <?php
        include_once("koneksi.php"); 
        
        // Cek jika form disubmit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Ambil data dari form
            $username = isset($_POST['username']) ? trim($_POST['username']) : '';
            $password = isset($_POST['password']) ? trim($_POST['password']) : '';
            $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';  
            $jabatan = isset($_POST['jabatan']) ? trim($_POST['jabatan']) : '';
            $level = isset($_POST['level']) ? trim($_POST['level']) : '';

            // Validasi input
            if (!empty($username) && !empty($password) && !empty($nama) && !empty($jabatan) && !empty($level)) {
                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Siapkan query
                $query = "INSERT INTO account (username, password, nama, jabatan, level) VALUES (?, ?, ?, ?, ?)";
                $stmt = $koneksi->prepare($query);

                if ($stmt) {
                    $stmt->bind_param("sssss", $username, $hashedPassword, $nama, $jabatan, $level);

                    if ($stmt->execute()) {
                        echo "<script>alert('Data berhasil disimpan!'); window.location.href = 'manajemenuser.php';</script>";
                    } else {
                        echo "<script>alert('Gagal menyimpan data: " . $stmt->error . "');</script>";
                    }

                    $stmt->close();
                } else {
                    echo "<script>alert('Gagal mempersiapkan query: " . $koneksi->error . "');</script>";
                }
            } else {
                echo "<script>alert('Semua field harus diisi!');</script>";
            }
        }
        ?>
    </div>
    <script>
        document.getElementById("backButton").addEventListener("click", function () {
            window.history.back();
        });
    </script>
</body>
</html>
