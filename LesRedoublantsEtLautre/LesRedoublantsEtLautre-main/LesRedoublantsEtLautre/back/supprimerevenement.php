<?php
session_start();
include 'bdd.php';

if (!isset($_SESSION['idUser']) || !isset($_POST['id'])) {
    http_response_code(400);
    exit;
}

$idUser = (int)$_SESSION['idUser'];
$idEvenement = (int)$_POST['id'];

$stmt1 = mysqli_prepare($sqli, "DELETE FROM participe WHERE idEvenement = ?");
mysqli_stmt_bind_param($stmt1, "i", $idEvenement);
mysqli_stmt_execute($stmt1);

$stmt2 = mysqli_prepare($sqli, "DELETE FROM evenement WHERE idEvenement = ? AND idUser = ?");
mysqli_stmt_bind_param($stmt2, "ii", $idEvenement, $idUser);
mysqli_stmt_execute($stmt2);

if (mysqli_stmt_affected_rows($stmt2) > 0) {
    http_response_code(200);
    echo json_encode(["status" => "ok"]);
} else {
    http_response_code(403);
    echo json_encode(["status" => "erreur"]);
}
?>
