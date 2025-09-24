<?php
include_once("koneksi.php");
include_once("function.php");

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    // Jika tidak login, arahkan ke halaman login
    header("Location: login.php");
    exit();
}

if ($_SESSION['level'] <> "Admin") {
    toastr_set("error", "Anda tidak dapat mengakses halaman ini");
    redirect("beranda.php");
}

if (post("id")) {
    $id = post("id");
    $username = post("username");
    $username_lama = post("username_lama");
    $password = post("password");
    $nama = post("nama");
    $jabatan = post("jabatan");
    $level = post("level");echo $level;
	if($username <> $username_lama){
		$r = mysqli_query($koneksi, "SELECT * FROM account where username='$username'");
		if(mysqli_num_rows($r)>0){
			echo '<script type="text/javascript">alert("Maaf username sudah ada.");</script>';
			redirect("user_detail.php?id=". $id);  
		}
	}
	if($password == ""){
		$q = mysqli_query($koneksi, "update account set username='$username',nama='$nama',jabatan='$jabatan',level='$level' where id='$id'");
	}else{
		$q = mysqli_query($koneksi, "update account set username='$username',nama='$nama',password=sha1('$password'),jabatan='$jabatan',level='$level' where id='$id'");
	}
    toastr_set("success", "Berhasil menyimpan data"); 
}
if (get("aksi")) {
    $aksi = get("aksi");
	$id = get("id");
	if($aksi=='hapus'){
		$r = mysqli_query($koneksi, "SELECT * FROM surat_pegawai where id_account='$id'");
		if(mysqli_num_rows($r)>0){
			toastr_set("error", "Tidak dapat menghapus data, data sudah dipakai pada Transport Lokal");
			redirect("manajemenuser.php");  
		}
		$q = mysqli_query($koneksi, "delete from account where id=$id");
		toastr_set("success", "Berhasil menghapus data");
		redirect("manajemenuser.php"); 
	}
    
}
?>
