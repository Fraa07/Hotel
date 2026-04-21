<?php
// Elenco pubblico di tutti gli hotel disponibili.
include 'header.php'; require_once('connessione.php');

// Query semplice: recupera tutte le strutture.
$stmt = $conn->prepare("SELECT * FROM hotel");
$stmt->execute();
$hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container">
    <h2 class="section-title">Hotel disponibili</h2>

    <?php if (count($hotels) > 0): ?>
        <div class="hotel-grid">
            <?php foreach ($hotels as $hotel): ?>
            <article class="hotel-card">
                <div class="hotel-img-container">
                    <img src="<?= htmlspecialchars($hotel['foto']) ?>" alt="<?= htmlspecialchars($hotel['nome']) ?>" onerror="this.onerror=null;this.src='https://picsum.photos/seed/hotel-card-<?= $hotel['id_hotel'] ?>/600/400';">
                </div>
                <div class="hotel-card-body">
                    <div class="stars"><?= str_repeat('★', $hotel['stelle']) ?></div>
                    <h3><?= htmlspecialchars($hotel['nome']) ?></h3>
                    <p class="text-muted">Indirizzo: <?= htmlspecialchars($hotel['indirizzo']) ?></p>
                    <a href="dettaglio_hotel.php?id_hotel=<?= $hotel['id_hotel'] ?>" class="btn btn-primary btn-block">Esplora camere</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty-state">Nessun hotel disponibile in questo momento.</p>
    <?php endif; ?>
</main>
<?php include 'footer.php'; ?>