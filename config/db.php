<?php  
$host="localhost";
$username="root";
$password="";
$database_name="pos_db";


$koneksi = new mysqli($host, $username, $password, $database_name);

if ($koneksi -> connect_errno) {
  echo "Failed to connect to MySQL: " . $koneksi -> connect_error;
  exit();

}




?>