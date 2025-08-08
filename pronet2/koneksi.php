<?php

$host="localhost";
$user="";
$password="";
$db="pronet2";

$kon = mysqli_connect($host,$user,$password,$db);
if (!$kon){
	  die("Koneksi gagal:".mysqli_connect_error());
}
?>