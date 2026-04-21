<?php
// Gestisce sia il form prenotazione (GET) sia il salvataggio (POST).
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Devi essere loggato per prenotare";
    header("Location: index_form.php");
    exit;
}

require_once('connessione.php');
$id_camera = 0;
$cameraInfo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Dati inviati dal form.
    $id_camera = $_POST['id_camera'] ?? 0;
    $data_inizio = $_POST['data_inizio'] ?? '';
    $data_fine = $_POST['data_fine'] ?? '';
    $data_oggi = date('Y-m-d');

    if ($id_camera <= 0 || $data_inizio === '' || $data_fine === '' || $data_inizio <= $data_oggi || $data_fine <= $data_inizio) {
        $_SESSION['error'] = "Controlla le date inserite: non puoi prenotare per oggi o per date passate";
        header("Location: prenota.php?id_camera=" . $id_camera);
        exit;
    }

    // Blocca prenotazioni su camere in manutenzione.
    $sqlCheckCamera = "SELECT stato FROM camera WHERE id_camera = :id_camera";
    $stmtCheckCamera = $conn->prepare($sqlCheckCamera);
    $stmtCheckCamera->bindParam(':id_camera', $id_camera, PDO::PARAM_INT);
    $stmtCheckCamera->execute();
    $camera = $stmtCheckCamera->fetch(PDO::FETCH_ASSOC);

    if (!$camera || $camera['stato'] === 'manutenzione') {
        $_SESSION['error'] = "Camera non disponibile per le date selezionate";
        header("Location: prenota.php?id_camera=" . $id_camera);
        exit;
    }

    // Verifica sovrapposizione intervalli: [inizio,fine] contro prenotazioni esistenti.
    $sqlOverlap = "SELECT COUNT(*) AS totale
                   FROM prenotazione
                   WHERE id_camera = :id_camera
                   AND :data_inizio <= data_fine
                   AND :data_fine >= data_inizio";
    $stmtOverlap = $conn->prepare($sqlOverlap);
    $stmtOverlap->bindParam(':id_camera', $id_camera, PDO::PARAM_INT);
    $stmtOverlap->bindParam(':data_inizio', $data_inizio, PDO::PARAM_STR);
    $stmtOverlap->bindParam(':data_fine', $data_fine, PDO::PARAM_STR);
    $stmtOverlap->execute();
    $overlap = $stmtOverlap->fetch(PDO::FETCH_ASSOC);

    if ($overlap['totale'] > 0) {
        $_SESSION['error'] = "Camera non disponibile per le date selezionate";
        header("Location: prenota.php?id_camera=" . $id_camera);
        exit;
    }

    // Inserimento nuova prenotazione.
    $id_user = $_SESSION['user_id'];
    $sqlInsert = "INSERT INTO prenotazione (id_user, id_camera, data_inizio, data_fine)
                  VALUES (:id_user, :id_camera, :data_inizio, :data_fine)";
    $stmtInsert = $conn->prepare($sqlInsert);
    $stmtInsert->bindParam(':id_user', $id_user, PDO::PARAM_INT);
    $stmtInsert->bindParam(':id_camera', $id_camera, PDO::PARAM_INT);
    $stmtInsert->bindParam(':data_inizio', $data_inizio, PDO::PARAM_STR);
    $stmtInsert->bindParam(':data_fine', $data_fine, PDO::PARAM_STR);

    if ($stmtInsert->execute()) {
        $_SESSION['success'] = "Prenotazione confermata!";
        header("Location: dashboard.php");
        exit;
    }

    $_SESSION['error'] = "Camera non disponibile per le date selezionate";
    header("Location: prenota.php?id_camera=" . $id_camera);
    exit;
}

if (!isset($_GET['id_camera'])) {
    header("Location: lista_hotel.php");
    exit;
}

$id_camera = $_GET['id_camera'];
if ($id_camera <= 0) {
    header("Location: lista_hotel.php");
    exit;
}

// Carica i dettagli da mostrare nel form (camera + nome hotel).
$sqlDettaglio = "SELECT c.id_camera, c.numero, c.tipologia, h.nome AS hotel_nome
                FROM camera c
                JOIN hotel h ON c.id_hotel = h.id_hotel
                WHERE c.id_camera = :id_camera";
$stmtDettaglio = $conn->prepare($sqlDettaglio);
$stmtDettaglio->bindParam(':id_camera', $id_camera, PDO::PARAM_INT);
$stmtDettaglio->execute();
$cameraInfo = $stmtDettaglio->fetch(PDO::FETCH_ASSOC);

if (!$cameraInfo) {
    header("Location: lista_hotel.php");
    exit;
}

include 'header.php';
?>

<main class="container">
    <section class="form-card">
        <h2>Prenota camera</h2>
        <?php $dataMinima = date('Y-m-d', strtotime('+1 day')); ?>
        <p><strong>Hotel:</strong> <?= htmlspecialchars($cameraInfo['hotel_nome']) ?></p>
        <p><strong>Camera:</strong> n. <?= htmlspecialchars($cameraInfo['numero']) ?> - <?= htmlspecialchars($cameraInfo['tipologia']) ?></p>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="msg-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="msg-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="prenota.php" method="POST">
            <input type="hidden" name="id_camera" value="<?= $id_camera ?>">

            <label for="data_inizio">Data inizio</label>
            <input type="date" id="data_inizio" name="data_inizio" min="<?= $dataMinima ?>" required>

            <label for="data_fine">Data fine</label>
            <input type="date" id="data_fine" name="data_fine" min="<?= $dataMinima ?>" required>

            <button class="btn btn-success" type="submit">Conferma prenotazione</button>
        </form>
    </section>
</main>
<?php include 'footer.php'; ?>
