<?php
session_start();
?>

<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RomBoom | Lecții interesante, pe înțelesul tuturor</title>
    <link rel="stylesheet" href="styles/style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <img src="images/fisier.gif" id="background-video">
    
    <br>
    <div class="incep">
        <p class="titlu">Lecții interesante, pe înțelesul tuturor</p>
    </div>
    <br>
    <div class="lcon">
        <p class="subtitlu">O varietate de lecții video și teste în conformitate cu programa școlară</p>
        <button id="showLoginFormButtonLcon">Autentificare</button>
        <p id="welc" class="subtitlu" style="font-size:2rem;"></p>

        <div class="container">
            <a href="lectie1.php">
                <div class="con1">
                    <p class="nume"><img src="images/pi.png" style="width: 20px;height: 20px;"> Matematică</p>
                    <hr>
                    <p class="info" style="font-weight: bold">Cuprins:</p>
                    <p class="info">•Grupuri</p>
                    <p class="info">•Analiză matematică</p>
                    <p class="info">•Videoclip interactiv</p>
                    <hr>
                </div>
            </a>
            <a href="lectie2.php">
                <div class="con1">
                    <p class="nume"><img src="images/speech.png" style="width: 20px;height: 20px;"> Limba și literatura română</p>
                    <hr>
                    <p class="info" style="font-weight: bold">Cuprins:</p>
                    <p class="info">•Plumb de G. Bacovia</p>
                    <p class="info">•Flori de mucigai de T. Arghezi</p>
                    <p class="info">•Test interactiv</p>
                    <hr>
                </div>
            </a>
            <a href="lectie3.php">
                <div class="con1">
                    <p class="nume"><img src="images/flask.png" style="width: 20px;height: 20px;"> Chimie</p>
                    <hr>
                    <p class="info" style="font-weight: bold">Cuprins:</p>
                    <p class="info">•Bazele chimiei organice</p>
                    <p class="info">•Alcooli</p>
                    <hr>
                </div>
            </a>
        </div>
        
        <div class="container">
            <a href="lectie4.php">
                <div class="con1">
                    <p class="nume"><img src="images/atom.png" style="width: 20px;height: 20px;"> Fizică</p>
                    <hr>
                    <p class="info" style="font-weight: bold">Cuprins:</p>
                    <p class="info">•Noțiuni termodinamice de bază</p>
                    <p class="info">•Rebus interactiv</p>
                    <hr>
                </div>
            </a>
            <a href="lectie5.php">
                <div class="con1">
                    <p class="nume"><img src="images/leaf.png" style="width: 20px;height: 20px;"> Biologie</p>
                    <hr>
                    <p class="info" style="font-weight: bold">Cuprins:</p>
                    <p class="info">•Țesuturi vegetale și animale</p>     
                    <p class="info">•Test interactiv</p>              
                    <hr>
                </div>
            </a>
            <a href="lectie6.php">
                <div class="con1">
                    <p class="nume"><img src="images/column.png" style="width: 20px;height: 20px;"> Istorie</p>
                    <hr>
                    <p class="info" style="font-weight: bold">Cuprins:</p>
                    <p class="info">•Revoluția industrială</p>     
                    <p class="info">•Epoca luminilor</p>            
                    <hr>
                </div>
            </a>
        </div>
        <p class="subtitlu" style="font-size:3rem;">Descoperă singur!</p>
        <div class="container2">
            <div class="elem">
                <p class="emoj">&#9997;</p>
                <p class="wr">Dezvoltă-ți cunoștințele!</p>
            </div>
            <img src="images/arrow.png">
            <div class="elem">
                <p class="emoj">&#128221;</p>
                <p class="wr">Testează-ți cunoștințele</p>
            </div>
            <img src="images/arrow.png">
            <div class="elem">
                <p class="emoj">&#128200;</p>
                <p class="wr">Îmbunătățește-ți rezultatele</p>
            </div>
        </div>

        <button id="showLoginFormButtonLcon2">Autentificare</button>

        <div class="accb" id="accbut">
            <p class="wr">Consultă-ți rezultatele în: </p>
            <button><a href="account.php">Contul meu</a></button>
        </div>   
    </div>
    <br>

    <div class="signuptext" id="loginForm" style="display: none;">
        <div class="main">
        
          <input type="checkbox" id="chk" aria-hidden="true">
          
          <div class="signup">
              <form method="POST" action="signup.php">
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
    const showLoginFormButtonLcon = document.getElementById('showLoginFormButtonLcon');
    const showLoginFormButtonLcon2 = document.getElementById('showLoginFormButtonLcon2');
    const showAccButton = document.getElementById('accbut');
    const welc = document.getElementById('welc');

    if (isUserAuthenticated) {
        showLoginFormButtonLcon.style.display = 'none';
        showLoginFormButtonLcon2.style.display = 'none';
        showAccButton.style.display = "flex";
        const userNume = <?php echo isset($_SESSION['user_nume']) ? json_encode($_SESSION['user_nume']) : 'null'; ?>;
        if (userNume) {
            welc.textContent = 'Bine ați venit, ' + userNume + '!';
            welc.style.display = 'block';
        }
    } else {
        showLoginFormButtonLcon.style.display = 'block';
        showLoginFormButtonLcon2.style.display = 'block';
        showAccButton.style.display = "none";
        welc.style.display = 'none';
    }

    showLoginFormButton.addEventListener('click', function () {
        loginForm.style.display = loginForm.style.display === 'none' ? 'block' : 'none';
    });

    showLoginFormButtonLcon.addEventListener('click', function () {
        if (loginForm.style.display === 'none') {
            loginForm.style.display = 'block';
        } else {
            loginForm.style.display = 'none';
        }
    });

    showLoginFormButtonLcon2.addEventListener('click', function () {
        if (loginForm.style.display === 'none') {
            loginForm.style.display = 'block';
        } else {
            loginForm.style.display = 'none';
        }
    });

</script>

</body>
</html>