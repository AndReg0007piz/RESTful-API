<?php
// Creo la connessione al database MySQL/MariaDB
// Parametri: host, utente, password, nome database
$conn = new mysqli("localhost", "root", "", "libreria");

// Controllo se la connessione è fallita
if ($conn->connect_error) {
    // Se c'è un errore, interrompo il programma e restituisco un messaggio JSON
    die(json_encode(["errore" => "Connessione fallita"]));
}
?>
