<?php
session_start();
require_once './back/bdd.php';

if (!isset($_SESSION['idUser'])) {
    header('Location: index.php');
    exit();
}

$idUser = (int) $_SESSION['idUser'];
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

if (!isset($_GET['id'])) {
    header('Location: connecter.php');
    exit();
}

$idEvenement = (int) $_GET['id'];
$sqli->set_charset("utf8mb4");
$message = '';

$stmtEvent = $sqli->prepare("SELECT * FROM evenement WHERE idEvenement = ? AND idUser = ?");
$stmtEvent->bind_param("ii", $idEvenement, $idUser);
$stmtEvent->execute();
$event = $stmtEvent->get_result()->fetch_assoc();
$stmtEvent->close();

if (!$event) {
    header('Location: connecter.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomEvenement = trim($_POST['nomEvenement']);
    $dateDebut = $_POST['dateDebutEvenement'];
    $dateFin = $_POST['dateFinEvenement'];
    $description = trim($_POST['descriptioEvenement']);
    $nbPlaces = (int) $_POST['nombrePlaceLimite'];
    $idHall = (int) $_POST['id_Hall'];
    $imgEvenement = $event['imgEvenement'];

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
        $update = $sqli->prepare("UPDATE evenement SET nomEvenement = ?, dateDebutEvenement = ?, dateFinEvenement = ?, descriptioEvenement = ?, `nombrePlaceLimité` = ?, imgEvenement = ?, id_Hall = ? WHERE idEvenement = ? AND idUser = ?");

        if ($update) {
            $update->bind_param("ssssisiii", $nomEvenement, $dateDebut, $dateFin, $description, $nbPlaces, $imgEvenement, $idHall, $idEvenement, $idUser);

            if ($update->execute()) {
                $message = "<div class='ok alert-msg'>L'événement a bien été modifié !</div>";
                $event['nomEvenement'] = $nomEvenement;
                $event['dateDebutEvenement'] = $dateDebut;
                $event['dateFinEvenement'] = $dateFin;
                $event['descriptioEvenement'] = $description;
                $event['nombrePlaceLimité'] = $nbPlaces;
                $event['imgEvenement'] = $imgEvenement;
                $event['id_Hall'] = $idHall;
            } else {
                $message = "<div class='danger alert-msg'>Erreur : " . htmlspecialchars($update->error) . "</div>";
            }
            $update->close();
        } else {
            $message = "<div class='danger alert-msg'>Erreur SQL : " . htmlspecialchars($sqli->error) . "</div>";
        }
    } else {
        $message = "<div class='moyen alert-msg'>Veuillez remplir tous les champs obligatoires.</div>";
    }
}

$dateDebutInput = date('Y-m-d\TH:i', strtotime($event['dateDebutEvenement']));
$dateFinInput = date('Y-m-d\TH:i', strtotime($event['dateFinEvenement']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un événement</title>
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
        <h1 class="titre">Modifier un événement</h1>

        <?= $message ?>

        <form action="modifierevenement.php?id=<?= $idEvenement ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nomEvenement">Nom de l'événement :</label>
                <input type="text" id="nomEvenement" name="nomEvenement" value="<?= htmlspecialchars($event['nomEvenement']) ?>" required>
            </div>

            <div class="form-group">
                <label for="dateDebutEvenement">Début événement:</label>
                <input type="datetime-local" id="dateDebutEvenement" name="dateDebutEvenement" value="<?= $dateDebutInput ?>" required>
            </div>

            <div class="form-group">
                <label for="dateFinEvenement">Fin événement:</label>
                <input type="datetime-local" id="dateFinEvenement" name="dateFinEvenement" value="<?= $dateFinInput ?>" required>
            </div>

            <div class="form-group">
                <label for="nombrePlaceLimite">Nombre de places maximums :</label>
                <input type="number" id="nombrePlaceLimite" name="nombrePlaceLimite" min="1" value="<?= (int) $event['nombrePlaceLimité'] ?>" required>
            </div>

            <div class="form-group">
                <label for="id_Hall">Le hall :</label>
                <select id="id_Hall" name="id_Hall" required>
                    <option value="2" <?= ((int) $event['id_Hall'] === 2) ? 'selected' : '' ?>>Ganon</option>
                    <option value="3" <?= ((int) $event['id_Hall'] === 3) ? 'selected' : '' ?>>Joh</option>
                </select>
            </div>

            <div class="form-group">
                <label for="imgEvenement">Image de l'événement :</label>
                <input type="file" id="imgEvenement" name="imgEvenement" accept="image/*">
            </div>

            <div class="form-group">
                <label for="descriptioEvenement">Description :</label>
                <textarea id="descriptioEvenement" name="descriptioEvenement" rows="4"><?= htmlspecialchars($event['descriptioEvenement']) ?></textarea>
            </div>

            <button type="submit">Enregistrer les modifications</button>
        </form>
    </div>

</body>
</html>
