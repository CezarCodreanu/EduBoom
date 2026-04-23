<?php
    $servername = "localhost"; 
    $username = "root";
    $password = ""; 
    $database = "sitegl"; 
    
    $connect = new mysqli($servername, $username, $password, $database);
    
    if ($connect->connect_error) {
        die("Conexiunea la baza de date a eșuat: " . $connect->connect_error);
    }
?>