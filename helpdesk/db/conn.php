<?php
$server='localhost';
$user='root';
$pass='';
$db='sfs';
$conn=new mysqli($server,$user,$pass,$db);
if($conn->connect_error)die($conn->connect_error);
?>