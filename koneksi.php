<?php
	$host = "localhost";
	$user = "root";
	$pass = "";
	$database = "db_buku";
	
	$mysqli = new mysqli($host, $user, $pass, $database);

// cek koneksi
if ($mysqli->connect_error) {
    die('Koneksi Database Gagal : ' . $mysqli->connect_error);
}
?>