<?php
// Avvia la sessione per salvare stato utente e messaggi.
session_start();

// Connessione al database.
require_once('connessione.php');

// Accetta solo richieste POST.
if($_SERVER['REQUEST_METHOD']==='POST'){
    // Legge username/email e password dal form.
    $input    = $_POST['username'];  
    $password = $_POST['pasword'];

    try {
        // Cerca l'utente per username oppure email.
        $sql = "SELECT * FROM users WHERE username = :input OR email = :input";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':input', $input);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Se non esiste nessun utente, torna al form di login.
        if (!$user) {
            $_SESSION['error'] = "Credenziali non valide.";
            header("Location: index_form.php");
            exit;
        }

        // Confronta la password inserita con quella hashata nel database.
        if (password_verify($password, $user['pasword'])) {

            // Azzera eventuali tentativi falliti e rimuove il blocco.
            $sql = "UPDATE users SET tentativi = 0, bloccato_fino = NULL WHERE id_user = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $user['id_user']);
            $stmt->execute();
            
            // Salva i dati principali nella sessione.
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];

            // Accesso consentito all'area privata.
            header("Location: dashboard.php");
            exit;

        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Errore di sistema";
        header("Location: index_form.php");
        exit;
    }
}else{
    // Evita l'esecuzione se il file viene chiamato direttamente.
    die("Errore! il form deve essre inviato tramite metodo post!");
}
