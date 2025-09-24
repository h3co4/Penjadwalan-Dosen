<?php
include 'db_connect.php';

$query = "SELECT nama_pegawai, tgl_mulai, tgl_selesai, kegiatan, tempat, deskripsi FROM surat";
$result = $conn->query($query);

$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}
echo json_encode($data);
$conn->close();
?>
