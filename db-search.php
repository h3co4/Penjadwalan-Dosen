<?php
include_once("koneksi.php");
include_once("function.php");

$login = cekSession();
if ($login == 0) {
    redirect("login.php");
}
if (isset($_GET['term'])) {
    
   $query = "SELECT * FROM account WHERE nama LIKE '%{$_GET['term']}%' LIMIT 25";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
     while ($user = mysqli_fetch_array($result)) {
      $res[] = $user['nama']." - ".$user['username'];
     }
    } else {
      $res = array();
    }
    //return json res
    echo json_encode($res);
}
?>
