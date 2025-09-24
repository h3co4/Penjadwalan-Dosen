<?php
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
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Transport Lokal</title>
  <link rel="icon" href="img/kemenperin.png" type="image/jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      display: flex;
      background: #f9f9f9;
    }

    .container {
      display: flex;
      height: 100vh;
    }

    .sidebar {
      height: 1195px;
      width: 250px;
      background: #0056D2;
      color: white;
      display: flex;
      flex-direction: column;
      padding: 20px;
    }

    .sidebar-header {
      font-size: 1.5rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: 30px;
    }

    .menu {
      list-style: none;
      padding: 0;
    }

    .menu li {
      margin-bottom: 15px;
    }

    .menu a {
      color: white;
      text-decoration: none;
      font-size: 1rem;
      display: flex;
      align-items: center;
      padding: 10px;
      border-radius: 5px;
    }

    .menu a.active, .menu a:hover {
      background: #003EA0;
    }

    .icon {
      margin-right: 10px;
    }

    .main-content {
      flex: 1;
      padding: 20px;
    }

    header h1 {
      font-size: 1.8rem;
      color: #0056D2;
      margin: 0;
    }

    .calendar {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      margin-top: 20px;
      width: 400%;
    }

    .calendar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .nav-btn {
      background: #0056D2;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1rem;
    }

    .calendar-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 10px;
    }

    .day {
      font-weight: 600;
      font-size: 1rem;
      color: #0056D2;
      text-align: center;
    }

    .date {
      position: relative;
      padding: 10px;
      background: #f1f1f1;
      border-radius: 5px;
      text-decoration: none;
      color: #333;
      display: flex;
      align-items: flex-start;
      height: 100px;
    }

    .date .number {
      position: absolute;
      top: 5px;
      right: 5px;
      font-size: 1rem;
      font-weight: bold;
    }

    .date.highlight {
      background: gray;
      color: white;
    }

    .date:hover {
      background: #003EA0;
      color: white;
      cursor: pointer;
    }

    .popup {
      position: absolute;
      top: 0;
      left: 100%;
      background: white;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      width: 200px;
      display: none;
      z-index: 10;
    }

    .popup.active {
      display: block;
    }
    .popup ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

.popup li {
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 5px;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

.popup li:hover {
    background-color: #e2e3e5;
}

  </style>
</head>
<body>
  <div class="container">
    <nav class="sidebar">
      <div class="sidebar-header"><h2>Transport Lokal</h2></div>
      <div>Selamat datang, <?php echo htmlspecialchars($username); ?>!</div>
      <ul class="menu">
        <li><a href="#" class="active"><i class="icon">🏠</i> Dashboard</a></li>
        <li><a href="daftarsurattugas.php"><i class="icon">📋</i> Daftar Surat Tugas</a></li>
        <li><a href="manajemenuser.php"><i class="icon">👤</i> Manajemen User</a></li>
        <li><a href="ubahpassword.php"><i class="icon">🔒</i> Ubah Password</a></li>
        <li>
  <a href="logout.php" onclick="return confirmLogout();">
    <i class="icon">🚪</i> Logout
  </a>
</li>

<script>
  function confirmLogout() {
    return confirm("Apakah Anda yakin ingin logout?");
  }
</script>

      </ul>
    </nav>

    <div class="main-content">
      <header>
        <h1>Dashboard</h1>
        <p>Informasi Data</p>
      </header>

      <div class="calendar">
        <div class="calendar-header">
          <button class="nav-btn" onclick="prevMonth()">&lt;</button>
          <h2 id="calendar-title"></h2>
          <button class="nav-btn" onclick="nextMonth()">&gt;</button>
        </div>
        <div class="calendar-grid" id="calendar-grid"></div>
      </div>
    </div>
  </div>

  <div class="popup" id="popup"></div>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script>
    const calendarGrid = document.getElementById('calendar-grid');
    const calendarTitle = document.getElementById('calendar-title');
    const popup = document.getElementById('popup');
    let currentDate = new Date();

    let employeeData = {}; 

    async function fetchEmployeeData() {
        try {
            const response = await fetch('getEmployeeData.php');
            if (!response.ok) throw new Error('Failed to fetch data');
            const data = await response.json();
           
            data.forEach(item => {
                const startDate = new Date(item.tgl_mulai);
                const endDate = new Date(item.tgl_selesai);
                while (startDate <= endDate) {
                    const dateKey = startDate.toISOString().split('T')[0];
                    if (!employeeData[dateKey]) {
                        employeeData[dateKey] = [];
                    }
                    employeeData[dateKey].push({
                        nama_pegawai: item.nama_pegawai,
                        kegiatan: item.kegiatan,
                        tempat: item.tempat,
                        deskripsi: item.deskripsi,
                    });
                    startDate.setDate(startDate.getDate() + 1); 
                }
            });

            renderCalendar(); 
        } catch (error) {
            console.error('Error fetching employee data:', error);
        }
    }

    function renderCalendar() {
        const month = currentDate.getMonth();
        const year = currentDate.getFullYear();
        const monthNames = [
            'January', 'February', 'March', 'April', 'May', 'June', 
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        calendarTitle.textContent = `${monthNames[month]} ${year}`;
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        calendarGrid.innerHTML = '';

        const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        dayNames.forEach(day => {
            const dayDiv = document.createElement('div');
            dayDiv.className = 'day';
            dayDiv.textContent = day;
            calendarGrid.appendChild(dayDiv);
        });

        for (let i = 0; i < firstDay; i++) {
            const emptyDiv = document.createElement('div');
            calendarGrid.appendChild(emptyDiv);
        }

        for (let i = 1; i <= daysInMonth; i++) {
            const dateDiv = document.createElement('a');
            dateDiv.href = `formcuti.php?date=${year}-${(month + 1).toString().padStart(2, '0')}-${i.toString().padStart(2, '0')}`;
            dateDiv.className = 'date';
            const dateNumber = document.createElement('span');
            dateNumber.className = 'number';
            dateNumber.textContent = i;
            dateDiv.appendChild(dateNumber);

            if (i === new Date().getDate() && month === new Date().getMonth() && year === new Date().getFullYear()) {
                dateDiv.classList.add('highlight');
            }

            const dateKey = `${year}-${(month + 1).toString().padStart(2, '0')}-${i.toString().padStart(2, '0')}`;
            if (employeeData[dateKey]) {
                dateDiv.addEventListener('mouseenter', () => showPopup(dateDiv, employeeData[dateKey]));
                dateDiv.addEventListener('mouseleave', hidePopup);
            }
            calendarGrid.appendChild(dateDiv);
        }
    }

    function showPopup(element, data) {
    popup.innerHTML = `<div class="popup-title">Karyawan :</div><ul>${
        data.map((item, index) => `
        <li style="background-color: ${getColor(index)};">
            <b>${index + 1}. ${item.nama_pegawai}</b> (${item.kegiatan} di ${item.tempat})<br>
            <span>${item.deskripsi}</span>
        </li>`).join('')
    }</ul>`;
    const rect = element.getBoundingClientRect();
    popup.style.top = `${rect.top + window.scrollY}px`;
    popup.style.left = `${rect.right + 10}px`;
    popup.classList.add('active');
}
function getColor(index) {
    const colors = ['#f8d7da', '#d4edda', '#d1ecf1', '#fff3cd', '#cce5ff'];
    return colors[index % colors.length];
}
    function hidePopup() {
        popup.classList.remove('active');
    }

    function prevMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    }

    function nextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    }

    fetchEmployeeData();
</script>


</body>
</html>
