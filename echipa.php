<?php
session_start();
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
        <p class="titlu">Echipa proiectului</p>
    </div>
    <br>
    <div class="lcon" style="height: 420px;">
        <div class="container">
            <div class="con1">
                <p class="cap">Proiectul de atestat a fost realizat de:</p>
                <p class="nume" style="font-size:25;">Codreanu Cezar</p>
                <br>
                <p class="cap">Profesor coordonator:</p>
                <p class="nume" style="font-size:25;">Amarie Bogdan</p>
                <center>-clasa a XI-a A-</center>
            </div>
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
    <script>
        
        const lectiiLista = document.getElementById('lectiiLista');
        const showAccButton = document.getElementById('accbut');

    </script>

</body></html>