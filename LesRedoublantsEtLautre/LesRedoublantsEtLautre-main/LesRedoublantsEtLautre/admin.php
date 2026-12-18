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
    $nomEvenement = trim($_POST['nomEvenement']);
    $dateDebut = $_POST['dateDebutEvenement'];
    $dateFin = $_POST['dateFinEvenement'];
    $description = trim($_POST['descriptioEvenement']);
    $nbPlaces = (int) $_POST['nombrePlaceLimite'];
    $idHall = (int) $_POST['id_Hall'];
    $imgEvenement = null;

    if (isset($_FILES['imgEvenement']) && $_FILES['imgEvenement']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = './evenement/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = strtolower(pathinfo($_FILES['imgEvenement']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($extension, $allowedExtensions)) {
            $newFileName = uniqid('event_', true) . '.' . $extension;
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($_FILES['imgEvenement']['tmp_name'], $destination)) {
                $imgEvenement = '/evenement/' . $newFileName;
            }
        }
    }

    if (!empty($nomEvenement) && !empty($dateDebut) && !empty($dateFin) && $nbPlaces > 0 && $idHall > 0) {
        $insert = $sqli->prepare("INSERT INTO evenement (nomEvenement, dateDebutEvenement, dateFinEvenement, descriptioEvenement, `nombrePlaceLimité`, imgEvenement, idUser, id_Hall) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        if ($insert) {
            $insert->bind_param("ssssisii", $nomEvenement, $dateDebut, $dateFin, $description, $nbPlaces, $imgEvenement, $idUser, $idHall);

            if ($insert->execute()) {
                $message = "<div class='ok alert-msg'>L'événement a bien été ajouté !</div>";
            } else {
                $message = "<div class='danger alert-msg'>Erreur : " . htmlspecialchars($insert->error) . "</div>";
            }
            $insert->close();
        } else {
            $message = "<div class='danger alert-msg'>Erreur SQL : " . htmlspecialchars($sqli->error) . "</div>";
        }
    } else {
        $message = "<div class='moyen alert-msg'>Veuillez remplir tous les champs obligatoires.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un évènement</title>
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

    <div class="block admin-box">
        <h1 class="titre">Ajouter un évènement</h1>

        <?= $message ?>

        <form action="admin.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nomEvenement">Nom de l'évènement :</label>
                <input type="text" id="nomEvenement" name="nomEvenement" required>
            </div>

            <div class="form-group">
                <label for="dateDebutEvenement">Début évènement:</label>
                <input type="datetime-local" id="dateDebutEvenement" name="dateDebutEvenement" required>
            </div>

            <div class="form-group">
                <label for="dateFinEvenement">Fin évènement:</label>
                <input type="datetime-local" id="dateFinEvenement" name="dateFinEvenement" required>
            </div>

            <div class="form-group">
                <label for="nombrePlaceLimite">Nombre de places maximums :</label>
                <input type="number" id="nombrePlaceLimite" name="nombrePlaceLimite" min="1" required>
            </div>

            <div class="form-group">
                <label for="id_Hall">Le hall :</label>
                <select id="id_Hall" name="id_Hall" required>
                    <option value="2">Ganon</option>
                    <option value="3">Joh</option>
                </select>
            </div>

            <div class="form-group">
                <label for="imgEvenement">Image de l'évènement:</label>
                <input type="file" id="imgEvenement" name="imgEvenement" accept="image/*">
            </div>

            <div class="form-group">
                <label for="descriptioEvenement">Description :</label>
                <textarea id="descriptioEvenement" name="descriptioEvenement" rows="4"></textarea>
            </div>

            <button type="submit">Publier l'événement</button>
        </form>
    </div>

</body>
</html>
