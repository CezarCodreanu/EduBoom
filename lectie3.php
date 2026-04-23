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
    <div class="incep2" style="width: 20%;">
        <p>Chimie</p>
    </div>
    <br>
    <div class="lcon" style="width: 100%; height: 600px;">
        <div class="container" style="display:flex;">
            <div class="con2" style="max-height: 550px; overflow-y: auto;">
                <hr>
                <img src="images/chimie1.png" style="height: 300px;">
                <img src="images/chimie2.png" style="height: 80px;">
                <hr>
            </div>

            <div class="con3" style="width: 20%; height:170px;">
                <p class="cap">CUPRINS:</p>
                    <div class="mag">
                        <button id="schimbaContinut">1</button>
                        <p class="info bis">Bazele chimiei organice</p>
                    </div>
                    <div class="mag">
                        <button id="schimbaContinut2">2</button>
                        <p class="info bis">Alcooli</p>
                    </div>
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
    <script src="scripts/main.js"></script>
    <script>

        const lectiiLista = document.getElementById('lectiiLista');
        const showAccButton = document.getElementById('accbut');
        
        const schimbaContinutButton = document.getElementById('schimbaContinut');
        const schimbaContinutButton2 = document.getElementById('schimbaContinut2');
        const con2 = document.querySelector('.con2');

        schimbaContinutButton2.addEventListener('click', function() {
            con2.innerHTML = 
                `
                    <hr>
                    <img src="images/chimie3.png">
                    <hr>`;
        });

        schimbaContinutButton.addEventListener('click', function() {
            con2.innerHTML = 
                    `
                    <hr>
                    <img src="images/chimie1.png" style="height: 400px;">
                    <img src="images/chimie2.png" style="height: 100px;">
                    <hr>`;
        });


    </script>

</body></html> 