<?php
include("../../../koneksi.php");

if(isset($_POST['tombolubah'])){

   $idpetugas = $_POST['idpetugas'];
   $nama = $_POST['nama'];
   $hp = $_POST['hp'];
   $username = $_POST['username'];
   $password = $_POST['password'];

   $sql = "UPDATE tbl_petugas SET idpetugas='$idpetugas', namapetugas='$nama', hp='$hp', username='$username', password='$password' WHERE idpetugas='$idpetugas'";
   $query = mysqli_query($db, $sql);

   if($query ){
      header('Location: ../../index.php?page=petugas&status=sukses');
   }else{
      header('Location: ../../index.php?page=petugasubah&status=gagal');
   }
}else{
   die("Akses dilarang...!");
}
?>