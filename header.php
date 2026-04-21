<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HotelBooking</title>
    <link rel="stylesheet" href="css.css">
</head>
<body class="has-navbar">
    <!-- Barra di navigazione condivisa in tutto il sito. -->
    <nav class="navbar">
        <div class="navbar-wrap">
            <div class="logo">
                <a href="index.php">Hotel<span>Booking</span></a>
            </div>
            <div class="nav-links">
                <!-- Menu dinamico: mostra login/registrazione oppure area utente in base alla sessione. -->
                <?php if (basename($_SERVER['PHP_SELF']) !== 'index.php'): ?>
                    <a href="index.php">Home</a>
                <?php endif; ?>
                <a href="lista_hotel.php">Hotel</a>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="index_form.php">Accedi</a>
                    <a href="register_form.php" class="btn btn-primary">Registrati</a>
                <?php else: ?>
                    <span>Ciao, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="dashboard.php">Le mie prenotazioni</a>
                    <a href="logout.php" class="btn btn-secondary">Esci</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>