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
        <p>Fizică</p>
    </div>
    <br>
    <div class="lcon" style="width: 100%; height: 600px;">
        <div class="container" style="display:flex;">
            <div class="con2">
                <div style="display:block;" id="t1">
                    <hr>
                    <img src="images/fizica.png">
                    <hr>
                </div>
                <div style="display:none;" id="r1">
                    <center><h1>Rebus interactiv&#9999;&#65039;</h1></center>
                        <br>
                        <center><table class="table1">
                            <tr>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td id="a1" class="white3"></td>
                                <td id="a2" class="white1"></td>
                                <td id="a3" class="white1"></td>
                                <td id="a4" class="white1"></td>
                                <td id="a5" class="white1"></td>
                                <td id="a6"class="white1"></td>
                                <td id="a7" class="white1"></td>
                            </tr>
                            <tr>
                                <td class="white2"></td>
                                <td id="b1" class="white1"></td>
                                <td id="b2" class="white1"></td>
                                <td id="b3" class="white1"></td>
                                <td id="b4" class="white1"></td>
                                <td id="b5" class="white1"></td>
                                <td id="b6" class="white1"></td>
                                <td id="b7" class="white3"></td>
                                <td id="b8" class="white1"></td>
                                <td id="b9" class="white1"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                            </tr>
                            <tr>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td id="c1" class="white3"></td>
                                <td id="c2" class="white1"></td>
                                <td id="c3" class="white1"></td>
                                <td id="c4" class="white1"></td>
                                <td id="c5" class="white1"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                            </tr>
                            <tr>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td id="d1" class="white1"></td>
                                <td id="d2" class="white3"></td>
                                <td id="d3" class="white1"></td>
                                <td id="d4" class="white1"></td>
                                <td id="d5" class="white1"></td>
                                <td id="d6" class="white1"></td>
                                <td id="d7" class="white1"></td>
                            </tr>
                            <tr>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td class="white2"></td>
                                <td id="e1" class="white3"></td>
                                <td id="e2" class="white1"></td>
                                <td id="e3" class="white1"></td>
                                <td id="e4" class="white1"></td>
                                <td id="e5" class="white1"></td>
                                <td id="e6" class="white1"></td>
                                <td id="e7" class="white1"></td>
                                <td id="e8" class="white1"></td>
                            </tr>
                        </table>
                        <p>1) Cantitatea de căldură necesară pentru a crește temperatura unui gram de apă cu un grad.</p>
                        <p>2) Transformarea unui corp din stare solidă în stare lichidă.</p>
                        <p>3) Mărimea fizică care are numele de ... mecanic.</p>
                        <p>4) Procesul prin care un gaz se transformă în lichid.</p>
                        <p>5) Efectul transferului de căldură între două corpuri în contact.</p>
                        <input type="text" id="input1"/> <br>
                        <button onclick="submitReb()">Introdu</button>
                    </center>
                </div>
            </div>

            <div class="con3" style="width: 20%; height:160px;">
                <p class="cap">CUPRINS:</p>
                    <div class="mag">
                        <button id="schimbaContinut">1</button>
                        <p class="info bis">Noțiuni termodinamice de bază</p>
                    </div>
                    <div class="mag">
                        <button id="schimbaContinut4">2</button>
                        <p class="info bis">Rebus interactiv</p>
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
        const schimbaContinutButton4 = document.getElementById('schimbaContinut4');
        const t1 = document.getElementById('t1');
        const r1 = document.getElementById('r1');
        const con2 = document.querySelector('.con2');

        schimbaContinutButton4.addEventListener('click', function() {
            if(t1.style.display === 'block'){
                t1.style.display = 'none';
                r1.style.display = 'block';
            } else if(r1.style.display === 'block'){
                r1.style.display = 'none';
                t1.style.display = 'block';
            }   
        });

        var list1 = ["Calorie", "Fuzionare", "Lucru", "Condens", "Radiatie"];
        const input1 = document.getElementById('input1');
        if (input1) {
            function submitReb(){ 
                var enterWord = input1.value;
                    if (enterWord == list1[0]){ 
                        a1.innerHTML = "C";
                        a2.innerHTML = "A";
                        a3.innerHTML = "L";
                        a4.innerHTML = "O";
                        a5.innerHTML = "R";
                        a6.innerHTML = "I";
                        a7.innerHTML = "E";
                    }
                    if (enterWord == list1[1]){ 
                        b1.innerHTML = "F";
                        b2.innerHTML = "U";
                        b3.innerHTML = "Z";
                        b4.innerHTML = "I";
                        b5.innerHTML = "O";
                        b6.innerHTML = "N";
                        b7.innerHTML = "A";
                        b8.innerHTML = "R";
                        b9.innerHTML = "E";
                    }
                    if (enterWord == list1[2]){ 
                        c1.innerHTML = "L";
                        c2.innerHTML = "U";
                        c3.innerHTML = "C";
                        c4.innerHTML = "R";
                        c5.innerHTML = "U";
                    }
                    if (enterWord == list1[3]){ 
                        d1.innerHTML = "C";
                        d2.innerHTML = "O";
                        d3.innerHTML = "N";
                        d4.innerHTML = "D";
                        d5.innerHTML = "E";
                        d6.innerHTML = "N"; 
                        d7.innerHTML = "S";  
                  }
                    if (enterWord == list1[4]){ 
                        e1.innerHTML = "R";
                        e2.innerHTML = "A";
                        e3.innerHTML = "D";
                        e4.innerHTML = "I";
                        e5.innerHTML = "A";
                        e6.innerHTML = "T";
                        e7.innerHTML = "I";
                        e8.innerHTML = "E";
                    }
                }
        }


        schimbaContinutButton.addEventListener('click', function() {
            con2.innerHTML = 
                    `
                    <hr>
                    <img src="images/fizica.png">
                    <hr>`;
                    
        });

    </script>

</body>
</html> 