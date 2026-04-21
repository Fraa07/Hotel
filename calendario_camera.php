<?php
// Mostra il calendario occupazione per una singola camera.
include 'header.php';
require_once('connessione.php');

if (!isset($_GET['id_camera'])) {
    header("Location: lista_hotel.php");
    exit;
}

$id_camera = $_GET['id_camera'];
$mese = (int) ($_GET['mese'] ?? date('n'));
$anno = (int) ($_GET['anno'] ?? date('Y'));
$id_hotel = $_GET['id_hotel'] ?? 0;

if ($mese < 1 || $mese > 12) {
    $mese = (int) date('n');
}

$sql = "SELECT data_inizio, data_fine FROM prenotazione WHERE id_camera = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id_camera, PDO::PARAM_INT);
$stmt->execute();
$prenotazioni = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Espande ogni intervallo prenotato in singole date Y-m-d.
$giorniOccupati = [];
foreach ($prenotazioni as $prenotazione) {
    $inizio = strtotime($prenotazione['data_inizio']);
    $fine = strtotime($prenotazione['data_fine']);
    while ($inizio <= $fine) {
        $giorniOccupati[] = date('Y-m-d', $inizio);
        $inizio = strtotime('+1 day', $inizio);
    }
}

$giorniOccupati = array_unique($giorniOccupati);
$timestampPrimo = strtotime($anno . '-' . $mese . '-01');
$giorniNelMese = date('t', $timestampPrimo);
$giornoSettimanaPrimo = date('N', $timestampPrimo);

$mesiItaliani = [
    1 => 'Gennaio',
    2 => 'Febbraio',
    3 => 'Marzo',
    4 => 'Aprile',
    5 => 'Maggio',
    6 => 'Giugno',
    7 => 'Luglio',
    8 => 'Agosto',
    9 => 'Settembre',
    10 => 'Ottobre',
    11 => 'Novembre',
    12 => 'Dicembre'
];

$backLink = $id_hotel > 0 ? 'dettaglio_hotel.php?id_hotel=' . $id_hotel : 'lista_hotel.php';

// Calcola i riferimenti per la navigazione mese precedente/successivo.
$mesePrecedente = $mese - 1;
$annoPrecedente = $anno;
if ($mesePrecedente < 1) {
    $mesePrecedente = 12;
    $annoPrecedente--;
}

$meseSuccessivo = $mese + 1;
$annoSuccessivo = $anno;
if ($meseSuccessivo > 12) {
    $meseSuccessivo = 1;
    $annoSuccessivo++;
}

$linkMesePrecedente = 'calendario_camera.php?' . http_build_query([
    'id_camera' => $id_camera,
    'id_hotel' => $id_hotel,
    'mese' => $mesePrecedente,
    'anno' => $annoPrecedente
]);

$linkMeseSuccessivo = 'calendario_camera.php?' . http_build_query([
    'id_camera' => $id_camera,
    'id_hotel' => $id_hotel,
    'mese' => $meseSuccessivo,
    'anno' => $annoSuccessivo
]);
?>

<main class="container">
    <section>
        <div class="calendar-nav">
            <a href="<?= htmlspecialchars($linkMesePrecedente) ?>" aria-label="Mese precedente">&larr; Mese precedente</a>
            <a href="<?= htmlspecialchars($linkMeseSuccessivo) ?>" aria-label="Mese successivo">Mese successivo &rarr;</a>
        </div>

        <h1 class="calendar-title"><?= $mesiItaliani[$mese] . ' ' . $anno ?></h1>

        <div class="table-wrap calendar-table">
            <table>
                <thead>
                    <tr>
                        <th>Lun</th>
                        <th>Mar</th>
                        <th>Mer</th>
                        <th>Gio</th>
                        <th>Ven</th>
                        <th>Sab</th>
                        <th>Dom</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $colonna = 1; ?>
                    <tr>
                        <?php for ($i = 1; $i < $giornoSettimanaPrimo; $i++): ?>
                            <td class="day-empty"></td>
                            <?php $colonna++; ?>
                        <?php endfor; ?>

                        <?php for ($giorno = 1; $giorno <= $giorniNelMese; $giorno++): ?>
                            <?php
                            $dataCompleta = $anno . '-' . str_pad($mese, 2, '0', STR_PAD_LEFT) . '-' . str_pad($giorno, 2, '0', STR_PAD_LEFT);
                            $classeGiorno = in_array($dataCompleta, $giorniOccupati) ? 'day-busy' : 'day-free';
                            ?>
                            <td class="<?= $classeGiorno ?>"><?= $giorno ?></td>
                            <?php $colonna++; ?>
                            <?php if ($colonna > 7 && $giorno !== $giorniNelMese): ?>
                                </tr><tr>
                                <?php $colonna = 1; ?>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php while ($colonna <= 7): ?>
                            <td class="day-empty"></td>
                            <?php $colonna++; ?>
                        <?php endwhile; ?>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Legenda dei colori del calendario. -->
        <p class="legend"><span>🟢Libero</span><span>🔴 Occupato</span></p>

        <a class="back-link" href="<?= htmlspecialchars($backLink) ?>">&larr; Torna all'hotel</a>
    </section>
</main>

<!-- Include il footer comune. -->
<?php include 'footer.php'; ?>
