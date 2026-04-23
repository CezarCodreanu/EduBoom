<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'connect.php';

    $email = $_POST['email'];
    $parola = $_POST['pswd'];

    $query = "SELECT ID, Nume, Email, Parola FROM users WHERE Email = ?";
    $stmt = mysqli_prepare($connect, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_bind_result($stmt, $user_id, $user_nume, $user_email, $stored_password);
        mysqli_stmt_fetch($stmt);
        
        if (password_verify($parola, $stored_password)) {
            session_start();
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_nume'] = $user_nume;
            $_SESSION['user_email'] = $email;
            $_SESSION['autentificat'] = true;
            header("Location: index1.php");
        } else {
            echo "Parola gresita.";
        }
    } else {
        echo "Nu exista un cont.";
    }

    mysqli_stmt_close($stmt);
}
?>

