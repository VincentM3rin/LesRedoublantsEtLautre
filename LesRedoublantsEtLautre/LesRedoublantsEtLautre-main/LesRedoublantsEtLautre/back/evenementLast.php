<?php

require("./bdd.php"); 


$requette = "SELECT * FROM evenement";

$resultat = mysqli_query($sqli, $requette );

$content = [];

// création de la liste d'evenement générale
while($unEnregistrement = mysqli_fetch_assoc($resultat)){

    $logEntry = [];
    $logEntry['idEvenement'] = $unEnregistrement['idEvenement'];
    $logEntry['nomEvenement'] = $unEnregistrement['nomEvenement'];
    $logEntry['dateDebutEvenement'] = $unEnregistrement['dateDebutEvenement'];
    $logEntry['dateFinEvenement'] = $unEnregistrement['dateFinEvenement'];
    $logEntry['descriptioEvenement'] = $unEnregistrement['descriptioEvenement'];
    $logEntry['nombrePlaceLimité'] = $unEnregistrement['nombrePlaceLimité'];
    
    // récupérer le nobre de place restante
    $requette2 = "SELECT  (nombrePlaceLimité - COUNT(P.idEvenement)) AS reste FROM participe P, evenement E WHERE P.idEvenement = E.idEvenement AND P.idEvenement = ".$unEnregistrement['idEvenement'];
    $resultat2 = mysqli_query($sqli, $requette2 );
    $nbPlaceRestante = mysqli_fetch_assoc($resultat2);

    // gérer le cas où il n'y a pas encore de réservastion
    if ($nbPlaceRestante['reste'] === null){
        $nbPlaceRestante['reste'] = $unEnregistrement['nombrePlaceLimité'];
    }
    $logEntry['nombrePlaceRestante'] = $nbPlaceRestante['reste'];

    $logEntry['imgEvenement'] = $unEnregistrement['imgEvenement'];
    $logEntry['idUser'] = $unEnregistrement['idUser'];
    $logEntry['id_Hall'] = $unEnregistrement['id_Hall'];

    //gérer le cas où il n'y a plus de place disponible
    if($nbPlaceRestante['reste'] != 0){
        $content[] = $logEntry; 
    }
    
}
    
// fonction pour faire un trie dans la liste <evenement - place> -> <evenement + place>
 
usort($content, function ($a, $b) {
    $resultatA = (int)$a['nombrePlaceRestante'] / (int)$a['nombrePlaceLimité'];
    $resultatB = (int)$b['nombrePlaceRestante'] / (int)$b['nombrePlaceLimité'];

    // Comparer les deux résultats (ordre croissant)
    return $resultatA <=> $resultatB;
});

echo json_encode($content);
?>