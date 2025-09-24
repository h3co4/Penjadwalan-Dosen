<?php
include_once("koneksi.php"); // Pastikan koneksi ke database benar

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if (!empty($keyword)) {
    $query = "SELECT username, nama FROM account WHERE nama LIKE ? OR username LIKE ? LIMIT 25";
    $stmt = $koneksi->prepare($query);
    if ($stmt) {
        $searchKeyword = "%$keyword%";
        $stmt->bind_param("ss", $searchKeyword, $searchKeyword);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = [
                    'username' => $row['username'],
                    'nama' => $row['nama']
                ];
            }
        }

        // Mengatur header sebagai JSON dan mengembalikan data
        header('Content-Type: application/json');
        echo json_encode($data);
    } else {
        // Jika ada kesalahan pada query
        header('Content-Type: application/json');
        echo json_encode(["error" => "Failed to prepare query."]);
    }
} else {
    // Jika keyword kosong, kembalikan array kosong
    header('Content-Type: application/json');
    echo json_encode([]);
}
?>
