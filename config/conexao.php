<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "levelclass";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Erro na conexão: " . mysqli_connect_error());
}
?>