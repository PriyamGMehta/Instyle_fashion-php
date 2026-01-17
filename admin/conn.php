<?php
    session_start();
    $hostname="localhost";
    $username="root";
    $password="";
    $database="project";

    $con=mysqli_connect($hostname,$username,$password,$database) or die("Cannot connect to database");
?>