<?php
// Area privata: mostra tutte le prenotazioni dell'utente loggato.
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index_form.php");
    exit;
}

require_once('connessione.php');
include 'header.php';

$id_user = $_SESSION['user_id'];
// Recupera prenotazioni con dati camera + hotel in una singola query.
$sql = "SELECT p.id_prenotazione, h.nome AS hotel_nome, c.numero, c.tipologia, p.data_inizio, p.data_fine
    FROM prenotazione p
    JOIN camera c ON p.id_camera = c.id_camera
    JOIN hotel h ON c.id_hotel = h.id_hotel
    WHERE p.id_user = :id_user
    ORDER BY p.data_inizio DESC";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id_user', $id_user, PDO::PARAM_INT);
$stmt->execute();
$prenotazioni = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container">
    <section>
        <h1 class="page-title">Le mie prenotazioni</h1>
        <p class="text-muted">Ciao <?= htmlspecialchars($_SESSION['username']) ?>, qui trovi tutte le tue prenotazioni.</p>

        <!-- Messaggi flash impostati dopo azioni come annullamento prenotazione. -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="msg-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="msg-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (count($prenotazioni) > 0): ?>
            <div class="booking-list">
                <?php foreach ($prenotazioni as $prenotazione): ?>
                    <article class="booking-item">
                        <div class="booking-item-info">
                            <h2><?= htmlspecialchars($prenotazione['hotel_nome']) ?></h2>
                            <p><?= htmlspecialchars($prenotazione['tipologia']) ?> · Camera <?= htmlspecialchars($prenotazione['numero']) ?></p>
                            <p><?= htmlspecialchars($prenotazione['data_inizio']) ?> - <?= htmlspecialchars($prenotazione['data_fine']) ?></p>
                        </div>

                        <form action="annulla_prenotazione.php" method="POST" onsubmit="return confirm('Vuoi davvero annullare questa prenotazione?');">
                            <input type="hidden" name="id_prenotazione" value="<?= $prenotazione['id_prenotazione'] ?>">
                            <button class="btn btn-danger" type="submit">Annulla</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Non hai ancora nessuna prenotazione.</p>
                <a class="btn btn-primary" href="lista_hotel.php">Vedi hotel</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include 'footer.php'; ?>
