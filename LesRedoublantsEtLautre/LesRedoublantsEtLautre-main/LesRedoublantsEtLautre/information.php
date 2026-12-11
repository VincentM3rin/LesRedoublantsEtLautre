<?php
require_once '../back/bdd.php';

$event = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $sqli->prepare("SELECT * FROM evenement WHERE idEvenement = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $event = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $event ? htmlspecialchars($event['nomEvenement']) : 'Événement introuvable' ?></title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="information.css">
</head>
<body>

    <?php require("./header.php"); ?>

    <main class="info-container">
        <?php if ($event): ?>
            <h1 class="info-titre"><?= htmlspecialchars($event['nomEvenement']) ?></h1>
            
            <?php if (!empty($event['imgEvenement'])): ?>
                <img class="info-image" src="<?= htmlspecialchars($event['imgEvenement']) ?>" alt="<?= htmlspecialchars($event['nomEvenement']) ?>">
            <?php endif; ?>

            <?php if (isset($event['descriptioEvenement'])): ?>
                <p class="info-description"><?= nl2br(htmlspecialchars($event['descriptioEvenement'])) ?></p>
            <?php endif; ?>

            <?php if (isset($event['dateDebutEvenement'])): ?>
                <p class="info-detail"><strong>Date :</strong> <?= htmlspecialchars($event['dateDebutEvenement']) ?></p>
            <?php endif; ?>

            <?php if (isset($event['nombrePlaceLimité'])): ?>
                <p class="info-detail"><strong>Places restantes :</strong> <?= htmlspecialchars($event['nombrePlaceLimité']) ?></p>
            <?php endif; ?>

            <div class="info-actions">
                <a href="index.php"><button type="button">Retour à l'accueil</button></a>
                <button type="button">S'inscrire</button>
            </div>
        <?php else: ?>
            <h2 class="info-erreur">Événement introuvable ou non sélectionné.</h2>
            <div class="info-erreur-actions">
                <a href="index.php"><button type="button">Retour à l'accueil</button></a>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="foot">
            <h1 class="titre">Nom de l'hotel</h1>
            <h1 class="titre">53-61 Rue de la Commune de Paris, 93300 Aubervilliers</h1>
            <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2622.2614256246184!2d2.37777677541522!3d48.91041129704538!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66c248416c5b7%3A0xf33aa3cdc0fea273!2sibis%20budget%20Paris%20Aubervilliers!5e0!3m2!1sfr!2sfr!4v1795183343810!5m2!1sfr!2sfr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            <h1 class="titre">07 82 64 78 11</h1>
            <h1 class="titre">Email.mail@email.com</h1>
            <br>
        </div>
    </footer>
</body>
</html>