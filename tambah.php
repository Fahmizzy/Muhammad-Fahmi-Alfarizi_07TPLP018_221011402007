<?php
require 'include/functions.php';

if(isset($_POST["daftar"])){
    if(daftar($_POST) >0){ 
         echo "<script>
                alert('Berhasil Daftar!');
                document.location.href='team_list.php';
              </script>";
    }else {
        echo "<script>
                alert('Gagal Daftar!');
                document.location.href='tournament.php';
              </script>";
    }
}
?>