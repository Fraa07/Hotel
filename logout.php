<?php
// Svuota e chiude la sessione corrente.
session_start();
session_unset();
session_destroy();

// Riporta alla pagina di login.
header("Location: index.php");
exit();