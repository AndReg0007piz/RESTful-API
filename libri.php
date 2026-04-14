<?php
// Imposto il tipo di risposta: JSON
header("Content-Type: application/json");

// Importo il file della connessione al database
require_once "db.php";

// Ottengo il metodo HTTP della richiesta (GET, POST, PUT, DELETE)
$method = $_SERVER['REQUEST_METHOD'];


// ==================== GET ====================
if ($method == "GET") {

    // Query SQL per prendere tutti i libri dal database
    $sql = "SELECT * FROM libri";

    // Eseguo la query
    $result = $conn->query($sql);

    // Creo un array vuoto dove salverò i libri
    $libri = [];

    // Ciclo tutte le righe del risultato
    while ($row = $result->fetch_assoc()) {
        // Aggiungo ogni libro all'array
        $libri[] = $row;
    }

    // Converto l'array in formato JSON e lo restituisco
    echo json_encode($libri);

    // Codice HTTP: OK
    http_response_code(200);
}


// ==================== POST ====================
elseif ($method == "POST") {

    // Leggo il corpo della richiesta (JSON) e lo converto in array PHP
    $data = json_decode(file_get_contents("php://input"), true);

    // Controllo che tutti i campi necessari siano presenti
    if (!isset($data['id'], $data['titolo'], $data['autore'], $data['anno'])) {
        // Se mancano dati, errore 400 (Bad Request)
        http_response_code(400);
        echo json_encode(["errore" => "Dati mancanti"]);
        exit;
    }

    // Salvo i dati ricevuti in variabili
    $id = $data['id'];
    $titolo = $data['titolo'];
    $autore = $data['autore'];
    $anno = $data['anno'];

    // Query SQL per inserire un nuovo libro
    $sql = "INSERT INTO libri VALUES ($id, '$titolo', '$autore', $anno)";

    // Eseguo la query
    if ($conn->query($sql)) {
        // Se va a buon fine, restituisco codice 201 (Created)
        http_response_code(201);
        echo json_encode(["messaggio" => "Libro aggiunto"]);
    } else {
        // Se errore, codice 500 (errore server)
        http_response_code(500);
        echo json_encode(["errore" => "Errore inserimento"]);
    }
}


// ==================== DELETE ====================
elseif ($method == "DELETE") {

    // Controllo se è stato passato l'id nella URL
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["errore" => "ID mancante"]);
        exit;
    }

    // Prendo l'id dalla query string
    $id = $_GET['id'];

    // Query SQL per eliminare il libro
    $sql = "DELETE FROM libri WHERE id = $id";

    // Eseguo la query
    $conn->query($sql);

    // Controllo se è stata eliminata almeno una riga
    if ($conn->affected_rows > 0) {
        // Eliminazione riuscita
        echo json_encode(["messaggio" => "Libro eliminato"]);
        http_response_code(200);
    } else {
        // Nessun libro trovato con quell'id
        echo json_encode(["errore" => "Libro non trovato"]);
        http_response_code(404);
    }
}


// ==================== PUT ====================
elseif ($method == "PUT") {

    // Controllo se è presente l'id
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["errore" => "ID mancante"]);
        exit;
    }

    // Prendo l'id
    $id = $_GET['id'];

    // Leggo i dati JSON dal body della richiesta
    $data = json_decode(file_get_contents("php://input"), true);

    // Controllo che tutti i dati necessari siano presenti
    if (!isset($data['titolo'], $data['autore'], $data['anno'])) {
        http_response_code(400);
        echo json_encode(["errore" => "Dati mancanti"]);
        exit;
    }

    // Salvo i dati in variabili
    $titolo = $data['titolo'];
    $autore = $data['autore'];
    $anno = $data['anno'];

    // Query SQL per aggiornare il libro
    $sql = "UPDATE libri SET 
            titolo='$titolo', 
            autore='$autore', 
            anno=$anno 
            WHERE id=$id";

    // Eseguo la query
    $conn->query($sql);

    // Controllo se è stato aggiornato qualcosa
    if ($conn->affected_rows > 0) {
        echo json_encode(["messaggio" => "Libro aggiornato"]);
        http_response_code(200);
    } else {
        echo json_encode(["errore" => "Libro non trovato"]);
        http_response_code(404);
    }
}


// ==================== METODO NON VALIDO ====================
else {
    // Se arriva un metodo non previsto (es. PATCH)
    http_response_code(405);
    echo json_encode(["errore" => "Metodo non consentito"]);
}


// Chiudo la connessione al database
$conn->close();
?>
