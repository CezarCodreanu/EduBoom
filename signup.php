<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'connect.php';

    $nume = $_POST['txt'];
    $email = $_POST['email'];
    $parola = $_POST['pswd'];

    $psw_hash = password_hash($parola, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (Nume, Parola, Email) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($connect, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $nume, $psw_hash, $email);
        
        if (mysqli_stmt_execute($stmt)) {
            $last_inserted_id = mysqli_insert_id($connect);
            echo "ID-ul unic: " . $last_inserted_id;
        } else {
            echo "Eroare la inregistrare.";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Eroare.";
    }

    header("Location: index1.php");
}
?>

