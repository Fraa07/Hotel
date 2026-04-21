<?php
// Richiede utente autenticato per annullare una prenotazione.
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index_form.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

require_once('connessione.php');

$id_user = $_SESSION['user_id'];
$id_prenotazione = $_POST['id_prenotazione'] ?? 0;

if ($id_prenotazione <= 0) {
    $_SESSION['error'] = 'Prenotazione non valida';
    header("Location: dashboard.php");
    exit;
}

$sqlPrenotazione = "SELECT id_camera FROM prenotazione WHERE id_prenotazione = :id_prenotazione AND id_user = :id_user";
$stmtPrenotazione = $conn->prepare($sqlPrenotazione);
$stmtPrenotazione->bindParam(':id_prenotazione', $id_prenotazione, PDO::PARAM_INT);
$stmtPrenotazione->bindParam(':id_user', $id_user, PDO::PARAM_INT);
$stmtPrenotazione->execute();
$prenotazione = $stmtPrenotazione->fetch(PDO::FETCH_ASSOC);

if (!$prenotazione) {
    $_SESSION['error'] = 'Prenotazione non trovata';
    header("Location: dashboard.php");
    exit;
}

$id_camera = $prenotazione['id_camera'];

// Elimina solo la prenotazione dell'utente corrente.
$sqlDelete = "DELETE FROM prenotazione WHERE id_prenotazione = :id_prenotazione AND id_user = :id_user";
$stmtDelete = $conn->prepare($sqlDelete);
$stmtDelete->bindParam(':id_prenotazione', $id_prenotazione, PDO::PARAM_INT);
$stmtDelete->bindParam(':id_user', $id_user, PDO::PARAM_INT);

if ($stmtDelete->execute()) {
    // Se la camera non ha piu prenotazioni, la rimette in stato libera.
    $sqlCount = "SELECT COUNT(*) AS totale FROM prenotazione WHERE id_camera = :id_camera";
    $stmtCount = $conn->prepare($sqlCount);
    $stmtCount->bindParam(':id_camera', $id_camera, PDO::PARAM_INT);
    $stmtCount->execute();
    $count = $stmtCount->fetch(PDO::FETCH_ASSOC);

    if ($count['totale'] == 0) {
        $stato_libera = 'libera';
        $sqlUpdate = "UPDATE camera SET stato = :stato WHERE id_camera = :id_camera";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bindParam(':stato', $stato_libera, PDO::PARAM_STR);
        $stmtUpdate->bindParam(':id_camera', $id_camera, PDO::PARAM_INT);
        $stmtUpdate->execute();
    }

    $_SESSION['success'] = 'Prenotazione annullata con successo';
    header("Location: dashboard.php");
    exit;
}

$_SESSION['error'] = 'Errore durante l\'annullamento della prenotazione';
header("Location: dashboard.php");
exit;
?>
