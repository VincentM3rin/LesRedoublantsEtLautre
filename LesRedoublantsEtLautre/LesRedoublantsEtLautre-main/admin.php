<?php
session_start();
require_once './back/bdd.php';

if (!isset($_SESSION['idUser'])) {
    header('Location: index.php');
    exit();
}

$idUser = $_SESSION['idUser'];
$nomUser = $_SESSION['nomUser'];

$stmt = $sqli->prepare("SELECT COUNT(idUser) AS NB FROM admin WHERE idUser = ?");
$stmt->bind_param("i", $idUser);
$stmt->execute();
$estAdmin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($estAdmin['NB'] == 0) {
    header('Location: connecter.php');
    exit();
}

$sqli->set_charset("utf8mb4");
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $date_event = $_POST['date_event'];
    $lieu = trim($_POST['lieu']);
    $description = trim($_POST['description']);

    if (!empty($titre) && !empty($date_event) && !empty($lieu)) {
        $insert = $sqli->prepare("INSERT INTO evenements (titre, date_event, lieu, description) VALUES (?, ?, ?, ?)");
        
        if ($insert) {
            $insert->bind_param("ssss", $titre, $date_event, $lieu, $description);

            if ($insert->execute()) {
                $message = "<p class='succes'>L'événement a bien été ajouté !</p>";
            } else {
                $message = "<p class='erreur'>Erreur lors de l'enregistrement : " . htmlspecialchars($insert->error) . "</p>";
            }
            $insert->close();
        } else {
            $message = "<p class='erreur'>Erreur de préparation de la requête : " . htmlspecialchars($sqli->error) . "</p>";
        }
    } else {
        $message = "<p class='erreur'>Veuillez remplir tous les champs obligatoires.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un événement</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <div class="head">
        <div><h1 class="titre">lesRedoublantsEtLautre</h1></div>
        <div><img class="pdp" src="./img/guillaume_president.png" alt="Photo de profil"></div>
        <div><h1 class="titre">Bonjour <?php echo htmlspecialchars($nomUser); ?></h1></div>

        <div class="divbtn">
            <button onclick="window.location.href='connecter.php'">Retour</button> 
            <button onclick="window.location.href='agenda.php'">Agenda</button>
            <button class="red" onclick="window.location.href='session/deconnexion.php'">Deconnexion</button>
        </div>
    </div>

    <br><br><br><br><br>

    <div class="container">
        <h1>Ajouter un événement</h1>

        <?= $message ?>

        <form action="admin.php" method="POST">
            <div class="form-group">
                <label for="titre">Titre de l'événement</label>
                <input type="text" id="titre" name="titre" required>
            </div>

            <div class="form-group">
                <label for="date_event">Date et heure</label>
                <input type="datetime-local" id="date_event" name="date_event" required>
            </div>

            <div class="form-group">
                <label for="lieu">Lieu</label>
                <input type="text" id="lieu" name="lieu" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"></textarea>
            </div>

            <button type="submit">Publier l'événement</button>
        </form>
    </div>

</body>
</html>
