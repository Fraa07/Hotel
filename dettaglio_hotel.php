<?php
// Pagina dettaglio: mostra info hotel e camere prenotabili.
include 'header.php';
require_once('connessione.php');

if (!isset($_GET['id_hotel'])) {
    header("Location: lista_hotel.php");
    exit;
}

$id_hotel = $_GET['id_hotel'];

$sqlHotel = "SELECT * FROM hotel WHERE id_hotel = :id";
$stmtHotel = $conn->prepare($sqlHotel);
$stmtHotel->bindParam(':id', $id_hotel, PDO::PARAM_INT);
$stmtHotel->execute();
$hotel = $stmtHotel->fetch(PDO::FETCH_ASSOC);

if (!$hotel) {
    header("Location: lista_hotel.php");
    exit;
}

// Carica tutte le camere dell'hotel.
$sqlCamere = "SELECT * FROM camera WHERE id_hotel = :id ORDER BY numero";
$stmtCamere = $conn->prepare($sqlCamere);
$stmtCamere->bindParam(':id', $id_hotel, PDO::PARAM_INT);
$stmtCamere->execute();
$camere = $stmtCamere->fetchAll(PDO::FETCH_ASSOC);

// Individua quali camere sono occupate nella data odierna.
$dataOggi = date('Y-m-d');
$sqlOccupateOggi = "SELECT DISTINCT id_camera
                    FROM prenotazione
                    WHERE data_inizio <= :oggi
                    AND data_fine >= :oggi";
$stmtOccupateOggi = $conn->prepare($sqlOccupateOggi);
$stmtOccupateOggi->bindParam(':oggi', $dataOggi, PDO::PARAM_STR);
$stmtOccupateOggi->execute();
$camereOccupateOggi = $stmtOccupateOggi->fetchAll(PDO::FETCH_COLUMN, 0);
?>

<main class="container">
    <section class="detail-card">
        <div class="detail-media">
            <img src="<?= htmlspecialchars($hotel['foto']) ?>" alt="<?= htmlspecialchars($hotel['nome']) ?>" onerror="this.onerror=null;this.src='https://picsum.photos/seed/hotel-card-<?= $hotel['id_hotel'] ?>/1200/700';">
        </div>
        <div class="detail-body">
            <div class="detail-header">
                <h1><?= htmlspecialchars($hotel['nome']) ?></h1>
                <p class="stelle"><?= str_repeat('★', $hotel['stelle']) ?></p>
            </div>
            <p class="detail-address"><?= htmlspecialchars($hotel['indirizzo']) ?></p>
            <p class="detail-description">Controlla le camere disponibili e scegli quella giusta per il tuo soggiorno.</p>
        </div>
    </section>

    <section>
        <h2 class="page-title">Camere disponibili</h2>
        <?php if (count($camere) > 0): ?>
            <div class="room-list">
                <?php foreach ($camere as $camera): ?>
                    <?php $occupataOggi = in_array($camera['id_camera'], $camereOccupateOggi); ?>
                    <article class="room-item">
                        <div class="room-info">
                            <p class="room-label">Camera <?= htmlspecialchars($camera['numero']) ?></p>
                            <h3><?= htmlspecialchars($camera['tipologia']) ?></h3>
                            <p class="room-text">
                                <?php if ($camera['stato'] === 'manutenzione'): ?>
                                    Camera in manutenzione.
                                <?php elseif ($occupataOggi): ?>
                                    Camera occupata oggi.
                                <?php else: ?>
                                    Camera libera e disponibile.
                                <?php endif; ?>
                            </p>
                        </div>

                        <div class="room-status">
                            <?php if ($camera['stato'] === 'manutenzione'): ?>
                                <span class="stato-manutenzione">Manutenzione</span>
                            <?php elseif ($occupataOggi): ?>
                                <span class="stato-occupata">Occupata oggi</span>
                            <?php else: ?>
                                <span class="stato-libera">Libera</span>
                            <?php endif; ?>
                        </div>

                        <div class="room-actions">
                            <?php if ($camera['stato'] !== 'manutenzione'): ?>
                                <a class="btn btn-success" href="prenota.php?id_camera=<?= $camera['id_camera'] ?>">Prenota</a>
                            <?php endif; ?>
                            <a class="btn btn-primary" href="calendario_camera.php?id_camera=<?= $camera['id_camera'] ?>&id_hotel=<?= $id_hotel ?>">Calendario</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">Nessuna camera disponibile per questo hotel.</div>
        <?php endif; ?>
        <a class="back-link" href="lista_hotel.php">&larr; Torna agli hotel</a>
    </section>
</main>
<?php include 'footer.php'; ?>
