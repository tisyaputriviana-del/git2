<?php
//mengkoneksi aplikasi dengan database
$koneksi = mysqli_connect ("localhost", "root", "", "akademik2");

//cek koneksi
if (mysqli_connect_errno()) {
    echo "koneksi data base gagal:" .
    mysqli_connect_errno (); }
    ?>






