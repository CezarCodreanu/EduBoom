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
        <p>Biologie</p>
    </div>
    <br>
    <div class="lcon" style="width: 100%; height: 600px;">
        <div class="container" style="display:flex;">
            <div class="con2">
                <hr>
                <img src="images/bio.png">
                <hr>
            </div>

            <div class="con3" style="width: 20%; height:170px;">
                <p class="cap">CUPRINS:</p>
                    <div class="mag">
                        <button id="schimbaContinut">1</button>
                        <p class="info bis">Țesuturi vegetale și animale</p>
                    </div>
                    <div class="mag">
                        <button id="schimbaContinut2">2</button>
                        <p class="info bis">Test interactiv</p>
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

        const questions = [
            {
                question: "Care este unitatea de bază structurală și funcțională a tuturor organismelor vii?",
                options: ["a) Atomul", "b) Celula", "c) Molecula"],
                correctAnswer: "b) Celula"
            },
            {
                question: "Unde are loc procesul de fotosinteză în celula vegetală?",
                options: ["a) În mitocondrii", "b) În nucleu", "c) În cloroplaste"],
                correctAnswer: "c) În cloroplaste"
            },
            {
                question: "Câte camere are inima unui mamifer (inclusiv omul)?",
                options: ["a) 2 camere", "b) 3 camere", "c) 4 camere"],
                correctAnswer: "c) 4 camere"
            },
            {
                question: "Care dintre următoarele baze azotate NU se găsește în molecula de ADN?",
                options: ["a) Adenina", "b) Uracilul", "c) Guanina"],
                correctAnswer: "b) Uracilul"
            },
            {
                question: "Ce sistem coordonează activitatea tuturor organelor prin impulsuri nervoase?",
                options: ["a) Sistemul endocrin", "b) Sistemul nervos", "c) Sistemul circulator"],
                correctAnswer: "b) Sistemul nervos"
            }
        ];

        schimbaContinutButton.addEventListener('click', function() {
            con2.innerHTML = 
                    `
                    <hr>
                    <img src="images/bio.png" style="height: 400px;">
                    <hr>`;
        });
        
        //if (isUserAuthenticated) {
            document.getElementById('schimbaContinut2').addEventListener('click', function() {
                const con2 = document.querySelector('.con2');
                con2.innerHTML = genQuestion(questions, 1);
                initQuiz(questions);
            });
        //}

    </script>

</body></html> 