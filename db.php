<?php
$servername="localhost";
$username="admin";
$password="root";
$database="sqltaskdb";

$connection=new mysqli($servername,$username,$password,$database);
if($connection->error){
    die ("connection failed:".$connection->connect_error);
}

?>