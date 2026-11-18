<?php

$servername = 'localhost';
$username = 'root';
$password = '';     // Laragon: password root kosong secara bawaan
$database = 'db_catshop';

// membuat koneksi
$koneksi = mysqli_connect($servername, $username, $password, $database);

// mengecek koneksi
if(!$koneksi) {
    die('Connection Failed:' . mysqli_connect_error());
}
 ?>
