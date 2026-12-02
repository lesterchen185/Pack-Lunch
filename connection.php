<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "PackLunch";

//crete connection
$conn=new PDO("mysql:host=$servername;dbname=$dbname",$username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS PackLunch";
$conn->exec($sql);
echo ("connected successfully<br>");
?>

