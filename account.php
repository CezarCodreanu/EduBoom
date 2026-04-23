<?php
session_start();

if (!isset($_SESSION['autentificat']) || $_SESSION['autentificat'] !== true) {
    header("Location: index1.php");
    exit; 
}
?>

<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RomBoom | Lecțiile mele</title>
    <link rel="stylesheet" href="styles/style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <img src="images/fisier.gif" id="background-video">
    
    <br>
    <div class="incep">
        <p class="titlu">Contul meu</p>
    </div>
    <br>
    <div class="lcon" style="height: 420px; display:flex;">
        <div class="container" style="display:block">
            <div class="con1" style="width:600px; height: 250px;">
                <center><p class="cap">INFORMAȚIILE CONTULUI:</p></center>
                <p class="nume" style="font-size:25;">Nume: <?php echo htmlspecialchars($_SESSION['user_nume'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="nume" style="font-size:25;">Email: <?php echo htmlspecialchars($_SESSION['user_email'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="nume" style="font-size:25;">Statut: elev</p>
                <p class="nume" style="font-size:25;">Rezultate: -in lucru-</p>
                <br>
                <hr>
                <center>-clasa a XI-a A-</center>
            </div>
            <button style="width:15%;"><a href="logout.php">Deconectare</a></button>
        </div>
    </div>
    <br>

    <div class="signuptext" id="loginForm" style="display: none;">
        <div class="main">
        
          <input type="checkbox" id="chk" aria-hidden="true">
          
          <div class="signup">
              <form method="POST" action="includes/signup.inc.php">
                  <label for="chk" aria-hidden="true">Sign up</label>
                  <input type="text" name="txt" placeholder="Nume" required="">
                  <input type="email" name="email" placeholder="Email" required="">
                  <input type="password" name="pswd" placeholder="Parola" required="">
                  <button>Sign up</button>
              </form>
          </div>
          
          <div class="login">
            <form method="POST" action="login.php">
                  <label for="chk" aria-hidden="true">Login</label>
                  <input type="email" name="email" placeholder="Email" required="">
                  <input type="password" name="pswd" placeholder="Parola" required="">
                  <button>Login</button>
              </form>
          </div>
        </div>		
    </div>
    <?php include 'footer.php'; ?>

    <script>
        const isUserAuthenticated = <?php echo (isset($_SESSION['autentificat']) && $_SESSION['autentificat'] === true) ? 'true' : 'false'; ?>;
    </script>
    <script src="main.js"></script>

</body></html>