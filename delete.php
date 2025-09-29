<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "db.php";
if (isset($_GET["id"])){
    $id=$_GET["id"];
    

    $sql="DELETE FROM Employees WHERE employeeid=$id";
    $result=$connection->query($sql);
    if (mysqli_query($connection,$sql)){
            $_SESSION['DeleteMessage']="Employee deleted Successfully";
    }else{
            $_SESSION['DeleteMessage']="Error".mysqli_error($connection);
    }
        
    

   }
header("location: /mytasksql/hello.php");
exit;
?>