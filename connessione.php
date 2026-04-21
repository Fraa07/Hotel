<?php
// Parametri connessione database MySQL.
$host = 'localhost';
$dbname = '5i11_hotel_db';
$user = '5I11';
$pass = '5I11';

try {
    // Crea connessione PDO e abilita errori come eccezioni.
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Messaggio neutro: non espone dettagli sensibili del DB.
    die('Errore connessione database');
}
