    <header>
        <div class="head">
            <div><h1 class="titre">Nom du site</h1></div>
            <div><img class="pdp" src="./img/guillaume_president.png"></div>
            <div class="divbtn">
                <button onclick="window.location.href='index.php'">Accueil</button> 
                <button onclick="window.location.href='agenda.php'">Agenda</button>
                <?php if (isset($_SESSION['idUser'])): ?>
                    <button onclick="window.location.href='connecter.php'">Voire tout</button>
                    <button onclick="window.location.href='admin.php'">Admin</button>
                    <button class="red" onclick="window.location.href='session/deconnexion.php'">Deconnexion</button>
                <?php else: ?>
                    <button onclick="window.location.href='connexion.php'">Connexion</button>
                <?php endif; ?>
            </div>
        </div>
    </header>
