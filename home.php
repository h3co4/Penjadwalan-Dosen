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
    h1, h2 {
      text-align: center;
    }
    form, .search-bar {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      max-width: 600px;
      margin: auto;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-top: 10px;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin: 5px 0 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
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
    .status {
      font-weight: bold;
    }
    .status.cuti { color: red; }
    .status.dinasLuar { color: blue; }
    .status.tugasLuar { color: green; }
  </style>
</head>
<body>

  <h1>Pengelolaan Cuti, Dinas Luar, dan Tugas Luar Pegawai</h1>

  <!-- Form Input -->
  <form id="leaveForm">
    <h2>Form Input Kegiatan Pegawai</h2>
    <label for="name">Nama Pegawai</label>
    <input type="text" id="name" required>
    
    <label for="type">Jenis Kegiatan</label>
    <select id="type" required>
      <option value="cuti">Cuti</option>
      <option value="dinasLuar">Dinas Luar</option>
      <option value="tugasLuar">Tugas Luar</option>
    </select>

    <label for="reason">Alasan Cuti (Jika Cuti)</label>
    <input type="text" id="reason" placeholder="Alasan Cuti (opsional)">
    
    <label for="startDate">Tanggal Mulai</label>
    <input type="date" id="startDate" required>
    
    <label for="endDate">Tanggal Selesai</label>
    <input type="date" id="endDate" required>

    <label for="description">Deskripsi Kegiatan</label>
    <textarea id="description" rows="4" required></textarea>

    <label for="leaveFile">Unggah Surat (PDF)</label>
    <input type="file" id="leaveFile" accept=".pdf" required>

    <button type="submit">Simpan</button>
  </form>

  <!-- Search Bar -->
  <div class="search-bar">
    <label for="searchName">Cari Nama Pegawai</label>
    <input type="text" id="searchName" placeholder="Masukkan Nama Pegawai...">
  </div>

  <!-- Tabel Data -->
  <table id="leaveTable">
    <thead>
      <tr>
        <th>Nama Pegawai</th>
        <th>Jenis Kegiatan</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Selesai</th>
        <th>Deskripsi</th>
        <th>Surat Cuti</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

  <script>
    const leaveForm = document.getElementById('leaveForm');
    const leaveTableBody = document.querySelector('#leaveTable tbody');
    const searchName = document.getElementById('searchName');

    leaveForm.addEventListener('submit', function(event) {
      event.preventDefault();
      
      const name = document.getElementById('name').value;
      const type = document.getElementById('type').value;
      const reason = document.getElementById('reason').value || '-';
      const startDate = document.getElementById('startDate').value;
      const endDate = document.getElementById('endDate').value;
      const description = document.getElementById('description').value;
      const leaveFile = document.getElementById('leaveFile').files[0];

      // Validasi file harus berupa PDF
      if (leaveFile && leaveFile.type !== 'application/pdf') {
        alert('Hanya file PDF yang diizinkan.');
        return;
      }

      // Membuat URL untuk file PDF yang diunggah agar bisa diakses dari tabel
      const fileUrl = URL.createObjectURL(leaveFile);

      // Menambahkan data ke tabel
      const newRow = document.createElement('tr');
      newRow.innerHTML = `
        <td>${name}</td>
        <td>${type}</td>
        <td>${startDate}</td>
        <td>${endDate}</td>
        <td>${description}</td>
        <td><a href="${fileUrl}" target="_blank">Lihat Surat</a></td>
        <td class="status ${type}">${getStatus(type, startDate, endDate)}</td>
      `;
      leaveTableBody.appendChild(newRow);

      // Reset form setelah submit
      leaveForm.reset();
    });

    // Fungsi untuk mendapatkan status pegawai
    function getStatus(type, startDate, endDate) {
      const today = new Date().toISOString().split('T')[0];
      if (today >= startDate && today <= endDate) {
        switch(type) {
          case 'cuti': return 'Sedang Cuti';
          case 'dinasLuar': return 'Sedang Dinas Luar';
          case 'tugasLuar': return 'Sedang Tugas Luar';
        }
      }
      return 'Tidak Aktif';
    }

    // Fungsi untuk mencari nama pegawai di tabel
    searchName.addEventListener('input', function() {
      const filter = searchName.value.toLowerCase();
      const rows = leaveTableBody.getElementsByTagName('tr');
      for (let i = 0; i < rows.length; i++) {
        const nameCell = rows[i].getElementsByTagName('td')[0];
        if (nameCell) {
          const name = nameCell.textContent.toLowerCase();
          rows[i].style.display = name.includes(filter) ? '' : 'none';
        }
      }
    });
  </script>

</body>
</html>
