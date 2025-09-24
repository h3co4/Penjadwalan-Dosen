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
    form {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      max-width: 600px;
      margin: auto;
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
  </style>
</head>
<body>

  <h1>Pengelolaan Cuti, Dinas Luar, dan Tugas Luar Pegawai</h1>

  <form id="leaveForm">
    <h2>Form Input Cuti</h2>
    <label for="name">Nama Pegawai</label>
    <input type="text" id="name" required>
    
    <label for="type">Jenis Kegiatan</label>
    <select id="type" required>
      <option value="cuti">Cuti</option>
      <option value="dinasLuar">Dinas Luar</option>
      <option value="tugasLuar">Tugas Luar</option>
    </select>

    <label for="reason">Alasan Cuti</label>
    <select id="reason" required>
      <option value="">Pilih Alasan Cuti</option>
      <option value="Sakit">Sakit</option>
      <option value="Keluarga">Urusan Keluarga</option>
      <option value="Liburan">Liburan</option>
      <option value="Pendidikan">Pendidikan</option>
    </select>
    
    <label for="startDate">Tanggal Mulai</label>
    <input type="date" id="startDate" required>
    
    <label for="endDate">Tanggal Selesai</label>
    <input type="date" id="endDate" required>

    <label for="description">Deskripsi Kegiatan</label>
    <textarea id="description" rows="4" required></textarea>

    <label for="leaveFile">Unggah Surat Cuti (PDF)</label>
    <input type="file" id="leaveFile" accept=".pdf" required>

    <button type="submit">Simpan</button>
  </form>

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
    <tbody></tbody>
  </table>

  <script>
    document.getElementById('leaveForm').addEventListener('submit', function(event) {
      event.preventDefault();
      
      const name = document.getElementById('name').value;
      const type = document.getElementById('type').value;
      const reason = document.getElementById('reason').value;
      const startDate = document.getElementById('startDate').value;
      const endDate = document.getElementById('endDate').value;
      const description = document.getElementById('description').value;
      const leaveFile = document.getElementById('leaveFile').files[0];

      // Validasi file harus berupa PDF
      if (leaveFile && leaveFile.type !== 'application/pdf') {
        alert('Hanya file PDF yang diizinkan.');
        return;
      }

      const tableBody = document.querySelector('#leaveTable tbody');
      const newRow = document.createElement('tr');
      
      // Membuat URL untuk file PDF yang diunggah agar bisa diakses dari tabel
      const fileUrl = URL.createObjectURL(leaveFile);

      newRow.innerHTML = `
        <td>${name}</td>
        <td>${type}</td>
        <td>${reason}</td>
        <td>${startDate}</td>
        <td>${endDate}</td>
        <td>${description}</td>
        <td><a href="${fileUrl}" target="_blank">Lihat Surat</a></td>
      `;
      
      tableBody.appendChild(newRow);
      
      document.getElementById('leaveForm').reset();
    });
  </script>

</body>
</html>
