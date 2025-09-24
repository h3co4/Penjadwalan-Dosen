<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengelolaan Cuti, Dinas Luar, dan Tugas Luar Pegawai</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      padding: 0;
      background-color: #f4f4f9;
    }
    h1 {
      text-align: center;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    table, th, td {
      border: 1px solid #ddd;
    }
    th, td {
      padding: 8px;
      text-align: left;
    }
    th {
      background-color: #f2f2f2;
    }
    .search-container {
      margin-bottom: 20px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
      display: flex;
    }
    .search-container input {
      flex: 1; /* Membuat input mengambil sisa ruang yang ada */
      margin-right: 10px; /* Menambahkan jarak antara input dan tombol */
    }
    .button-container {
      text-align: center; /* Menengahkan tombol */
      margin-top: 20px; /* Jarak atas untuk tombol */
    }
    button {
      background-color: #28a745;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>

  <h1>Pengelolaan Cuti, Dinas Luar, dan Tugas Luar Pegawai</h1>

  <!-- Menu Pencarian -->
  <div class="search-container">
    <input type="text" id="searchInput" placeholder="Cari berdasarkan Nama Pegawai..." />
    <button id="searchButton">Cari</button>
  </div>

  <!-- Tombol Ajukan Cuti -->
  <div class="button-container">
    <a href="cuti.html">
      <button>Ajukan Cuti/Dinas Luar/Tugas Luar</button>
    </a>
  </div>

  <table id="leaveTable">
    <thead>
      <tr>
        <th>Nama Pegawai</th>
        <th>Jenis Kegiatan</th>
        <th>Alasan Cuti</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Selesai</th>
        <th>Deskripsi</th>
        <th>Surat Cuti</th>
      </tr>
    </thead>
    <tbody>
      <!-- Contoh data untuk tabel, bisa dihapus saat tabel diisi dengan data aktual -->
      <tr>
        <td>John Doe</td>
        <td>Cuti</td>
        <td>Sakit</td>
        <td>2024-10-01</td>
        <td>2024-10-05</td>
        <td>Berobat ke rumah sakit</td>
        <td><a href="#">Lihat Surat</a></td>
      </tr>
    </tbody>
  </table>

  <script>
    // Event listener untuk pencarian pegawai
    document.getElementById('searchButton').addEventListener('click', function() {
      const searchValue = document.getElementById('searchInput').value.toLowerCase();
      const rows = document.querySelectorAll('#leaveTable tbody tr');

      rows.forEach(row => {
        const nameCell = row.cells[0].textContent.toLowerCase();
        if (nameCell.includes(searchValue)) {
          row.style.display = ''; // Tampilkan baris jika sesuai
        } else {
          row.style.display = 'none'; // Sembunyikan baris jika tidak sesuai
        }
      });
    });
  </script>

</body>
</html>
