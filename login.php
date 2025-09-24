<?php
// Mulai session
session_start();

// Koneksi ke database
$servername = "localhost";
$database = "db_stmi";
// $database = "transport_292";
$username = "root";
$password = "";
$conn = mysqli_connect($servername, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitasi input
    $input_username = htmlspecialchars(trim($_POST['username']));
    $input_password = htmlspecialchars(trim($_POST['password']));

    // Validasi input kosong
    if (empty($input_username) || empty($input_password)) {
        $response = ['status' => 'error', 'message' => 'Nama pengguna dan kata sandi tidak boleh kosong!'];
        echo json_encode($response);
        exit;
    }

    // Query cek user
    $query = "SELECT * FROM account WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 's', $input_username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Ambil password dari database
        $db_password = $row['password'];

        // Verifikasi password menggunakan password_verify
        if (password_verify($input_password, $db_password)) {
            // Login berhasil, simpan data user di session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['jabatan'] = $row['jabatan'];
            $_SESSION['level'] = $row['level'];

            $response = ['status' => 'success', 'message' => 'Login berhasil!'];
        } else {
            $response = ['status' => 'error', 'message' => 'Nama pengguna atau kata sandi salah!'];
        }
    } else {
        $response = ['status' => 'error', 'message' => 'Nama pengguna atau kata sandi salah!'];
    }

    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="img/kemenperin.png" type="image/jpeg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 300px;
        }

        img {
            width: 100%;
            height: auto;
            margin-bottom: 20px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #008cff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #007acc;
        }

        .error {
            color: red;
            font-size: 14px;
            display: none;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <img src="img/logo.png" alt="Logo Politeknik STMI Jakarta">
        <h2>Login Admin</h2>
        <form id="loginForm">
            <input type="text" name="username" id="username" placeholder="Nama Pengguna">
            <input type="password" name="password" id="password" placeholder="Kata Sandi">
            <input type="submit" value="Login">
        </form>
        <div class="error" id="errorMessage"></div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(this);

            fetch('login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = 'beranda.php';
                } else {
                    document.getElementById('errorMessage').innerText = data.message;
                    document.getElementById('errorMessage').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    </script>

</body>
</html>
