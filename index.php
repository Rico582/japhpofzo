<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"> <!-- Stelt UTF-8 in als karakterset voor de pagina, ondersteunt de meeste talen. -->
    <title>Cijferlijst</title> <!-- Titel van de pagina, zichtbaar in de tab van de browser. -->
    <link rel="stylesheet" href="style.css"> <!-- Link naar het externe CSS-bestand voor alle stijlen -->
</head>
<body>
    <a href="zoeken.php">Zoeken</a> <!-- Link naar de zoekpagina -->
    <a href="invoeren.php">Invoeren</a> <!-- Link naar de invoerpagina -->

<?php
// ===== STAP 1: DATABASEVERBINDING INHALEN =====
include 'connect.php'; // Voegt het bestand voor de databaseverbinding toe

// ===== STAP 1B: SESSIES STARTEN VOOR MELDINGEN =====
// Start een sessie om berichten van andere pagina's (bijv. verwijder.php) weer te geven
session_start();

// ===== STAP 1C: TOON SESSIEBERICHT ALS ER EEN IS =====
// Controleert of er een bericht in de sessie is (bijv. na een succesvol verwijderen)
if (isset($_SESSION['message']) && isset($_SESSION['messageType'])) {
    $messageClass = ($_SESSION['messageType'] === 'success') ? 'success' : 'error';
    echo "<p class=\"" . htmlspecialchars($messageClass) . "\">" . htmlspecialchars($_SESSION['message']) . "</p>";

    // Verwijder het bericht uit de sessie zodat het niet opnieuw wordt weergegeven
    unset($_SESSION['message']);
    unset($_SESSION['messageType']);
}

// Try-catch blok vangt databasefouten op en voorkomt dat de pagina crasht
try {
    // Bereidt de SQL-query voor om ALLE gegevens van de tabel 'cijfersv2' op te halen
    // De ? placeholders worden later in execute() vervangen (als nodig voor veiligheid)
    $query = $db->prepare("SELECT * FROM cijfersv2");

    // Voert de voorbereide query uit
    // Dit voorkomt SQL-injectie-aanvallen omdat de parameters gescheiden zijn
    $query->execute();

    // Haalt alle resultaten op als een associatieve array
    // PDO::FETCH_ASSOC betekent dat kolommen als associatieve array worden geretourneerd
    $result = $query->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Als er een databasefout optreedt, wordt deze hier afgevangen
    // htmlspecialchars() beschermt tegen XSS door speciale karakters in de foutmelding af te handelen
    die("<p class='error'><strong>Fout bij ophalen gegevens:</strong> " . htmlspecialchars($e->getMessage()) . "</p>");
}

// ===== STAP 3: CONTROLE OP LEGE GEGEVENS =====
// Controleert of de query resultaten heeft opgeleverd
if (empty($result)) {
    // Als er geen records zijn, toont dit bericht in plaats van een lege tabel
    echo "<p><strong>Geen gegevens gevonden in de database.</strong></p>";
} else {
// ===== STAP 4: TABEL WEERGEVEN MET GEGEVENS =====
// Start de HTML-tabel
echo "<table>";

// Voegt de kolomkoppen toe met onclick-events voor sorteren
echo "<th onclick='sortTable(1)'>Cijfer</th>";
echo "<th onclick='sortTable(2)'>Vak</th>";
echo "<th onclick='sortTable(3)'>Docent</th>";
echo "<th>Acties</th>";
}


// ===== STAP 5: LOOP DOOR ALLE RECORDS =====
// Loopt door elk record in de resultaten set
foreach ($result as $data) {
    echo "<tr>";

    // Zet elke waarde om naar HTML-entiteiten met htmlspecialchars()
    // Dit voorkomt XSS-aanvallen door schadelijke code onschadelijk te maken
    // De data wordt dus als TEXT weergegeven, niet als HTML/JavaScript
    echo "<td>" . htmlspecialchars($data['leerling']) . "</td>";
    echo "<td>" . htmlspecialchars($data['cijfer']) . "</td>";
    echo "<td>" . htmlspecialchars($data['vak']) . "</td>";
    echo "<td>" . htmlspecialchars($data['docent']) . "</td>";

    // Voegt een 'Verwijder' link toe met:
    // - De ID van het record in de URL als parameter (veilig met htmlspecialchars())
    // - Een JavaScript confirmDelete() functie die een bevestiging vraagt voor verwijdering
    // - De class 'delete-link' voor rode styling
    echo "<td><a href='verwijder.php?id=" . htmlspecialchars($data['id']) . "' class='delete-link' onclick='return confirmDelete()'>Verwijder</a></td>";

    echo "</tr>";
}

// Sluit de tabel af
echo "</table>";
?>
<script src="app.js"></script>
</body>
</html>
















