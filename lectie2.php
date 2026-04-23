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
    <div class="incep2" style="width: 30%;">
        <p>Limba și literatura română</p>
    </div>
    <br>
    <div class="lcon" style="width: 100%; height: 600px;">
        <div class="container" style="display:flex;">
            <div class="con2" style="">
                <hr>
                <img src="images/plumb.png" style="height: 400px;">
                <hr>
            </div>

            <div class="con3" style="width: 20%; height:220px;">
                <p class="cap">CUPRINS:</p>
                    <div class="mag">
                        <button id="schimbaContinut">1</button>
                        <p class="info bis">Plumb de G. Bacovia</p>
                    </div>
                    <div class="mag">
                        <button id="schimbaContinut2">2</button>
                        <p class="info bis">Flori de mucigai de T. Arghezi</p>
                    </div>
                    <div class="mag">
                        <button id="schimbaContinut3">3</button>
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
        const schimbaContinutButton3 = document.getElementById('schimbaContinut3');
        const con2 = document.querySelector('.con2');

        schimbaContinutButton2.addEventListener('click', function() {
        con2.innerHTML = 
                    `
                    <hr>
                    <img src="images/flori.png" style="height: 500px;">
                    <hr>`;
        });

        schimbaContinutButton.addEventListener('click', function() {
            con2.innerHTML = 
                    `
                    <hr>
                    <img src="images/plumb.png" style="height: 400px;">
                    <hr>`;
        });

        const questions = [
            {
                question: "Ce simbolizează motivul plumbului în poezia lui Bacovia?",
                options: ["a) Greutatea responsabilităților sociale", 
                        "b) Sentimentul de apăsare, tristețe și moarte", 
                        "c) O viață plină de realizări"],
                correctAnswer: "b) Sentimentul de apăsare, tristețe și moarte"
            },
            {
                question: "Care este tema principală a poeziei Flori de mucigai?",
                options: ["a) Frumusețea vieții rustice", 
                        "b) Critica iubirii idealizate", 
                        "c) Lupta artistului cu suferința"],
                correctAnswer: "c) Lupta artistului cu suferința"
            },
            {
                question: "Care este trăsătura comună dintre cele două poezii?",
                options: ["a) Explorarea condiției umane prin simboluri", 
                        "b) Reflecția asupra naturii", 
                        "c) Exprimarea optimismului"],
                correctAnswer: "a) Explorarea condiției umane prin simboluri"
            }
        ];

        //if (isUserAuthenticated) {
            document.getElementById('schimbaContinut3').addEventListener('click', function() {
                const con2 = document.querySelector('.con2');
                con2.innerHTML = genQuestion(questions, 1);
                initQuiz(questions);
            });
        //}
            
    </script>

</body></html> 