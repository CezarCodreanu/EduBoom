<header>
        <div class="logo" style="margin-right: 10px;">
            <a href="index1.php"><img src="images/logo2.png" alt="Emblema" style="padding-right:20px;"></a>
        </div>     
        <nav>
            <div class="lectii logo" onclick="toggleLectii()">
                <a href="#" class="redir">&#128218;Lecții și teste</a>
                    <div class="lectii-lista" id="lectiiLista">
                        <a href="lectie1.php"><img src="images/pi.png" style="width: 15px;height: 15px;"> Matematică</a>
                        <a href="lectie2.php"><img src="images/speech.png" style="width: 15px;height: 15px;"> Limba și literatura română</a> 
                        <a href="lectie3.php"><img src="images/flask.png" style="width: 15px;height: 15px;"> Chimie</a> 
                        <a href="lectie4.php"><img src="images/atom.png" style="width: 15px;height: 15px;"> Fizică</a> 
                        <a href="lectie5.php"><img src="images/leaf.png" style="width: 15px;height: 15px;"> Biologie</a>
                        <a href="lectie6.php"><img src="images/column.png" style="width: 15px;height: 15px;"> Istorie</a>
                    </div>
            </div>
        </nav>
        <div class="search-bar">
            <form>
                <input type="text" placeholder="Caută..." style="font-family: 'Jost', sans-serif;">
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div id="showLoginFormButton" class="logo kill"><img src="images/user.png" style="cursor:pointer;"></div>
        
        <div id="showProfileButton" class="lectii logo kill" onclick="toggleOptions()">
            <img src="images/user2.png" style="cursor:pointer;">
            <div class="cont-lista" id="consLista">
                <a href="account.php">Contul meu</a>
                <a href="logout.php">Deconectare</a>
            </div>
        </div>
    </header>