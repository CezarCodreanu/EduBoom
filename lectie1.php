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
    <div class="incep2">
        <p>Matematică</p>
    </div>
    <br>
    <div class="lcon" style="width: 100%; height: 600px;">
        <div class="container" style="display:flex;">
            <div class="con2">
                <hr>
                <img src="images/grup.png">
                <hr>
            </div>

            <div class="con3" style="width: 20%; height: 230px;">
                <p class="cap">CUPRINS:</p>
                    <div class="mag">
                        <button id="schimbaContinut">1</button>
                        <p class="info bis">Grupuri</p>
                    </div>
                    <div class="mag">
                        <button id="schimbaContinut2">2</button>
                        <p class="info bis">Analiză matematică</p>
                    </div>
                    <div class="mag">
                        <button id="schimbaContinut3">3</button>
                        <p class="info bis">Videoclip interactiv</p>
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
                    `<hr>
                    <img src="images/analiza.png">
                    <hr>`;
            con2.style.height = "550px";
        });

        schimbaContinutButton3.addEventListener('click', function() {
            con2.innerHTML = 
                    `<div class="video-container">
                    <video id="video">
                        <source src="videos/mate.mp4" type="video/mp4">
                    </video>
                    <div class="controls">
                        <button id="play-pause"><i class="fa fa-play"></i></button>
                        <button id="stop"><i class="fa fa-stop"></i></button>
                        <button id="fullsc"><i class="fa fa-expand"></i></button>
                    </div>`
    
            var video = document.getElementById("video");
            if (video) {
                var playButton = document.getElementById("play-pause");
                var stopButton = document.getElementById("stop");
                var fullButton = document.getElementById("fullsc");
                playButton.addEventListener("click", function() {
                    if (video.paused) {
                        video.play();
                        playButton.innerHTML = '<i class="fa fa-pause"></i>';
                    } else {
                        video.pause();
                        playButton.innerHTML = '<i class="fa fa-play"></i>';
                    }
            });

            stopButton.addEventListener("click", function() {
                video.currentTime = 0;
                video.pause();
                playButton.innerHTML = '<i class="fa fa-play"></i>';
            });

            fullButton.addEventListener("click", function() {
                if (video.requestFullscreen) {
                    video.requestFullscreen();
                } else if (video.webkitRequestFullscreen) {
                    video.webkitRequestFullscreen();
                } else if (video.msRequestFullscreen) {
                    video.msRequestFullscreen();
                }
            });
        } else {
        console.error("Elementul video nu a fost găsit în DOM.");
        }

        });

        schimbaContinutButton.addEventListener('click', function() {
            con2.innerHTML = 
                    `<hr>
                    <img src="images/grup.png">
                    <hr>`;
        });

    </script>

</body></html>