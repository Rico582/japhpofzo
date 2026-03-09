<?php
// ===== STAP 0: SESSIES INITIALISEREN =====
session_start();

// ===== STAP 1: CONTROLEER OF FORMULIER IS INGEDIEND =====
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ===== STAP 2: DATABASEVERBINDING INHALEN =====
    include 'connect.php';

    // ===== STAP 3: VALIDATIE VAN INGEVOERDE GEGEVENS =====
    $errors = array();

    // LEERLING VALIDATIE
    $leerling = isset($_POST['leerling']) ? htmlspecialchars(trim($_POST['leerling'])) : '';
    if (empty($leerling)) {
        $errors['leerling'] = "Leerlingnaam is verplicht.";
    } elseif (strlen($leerling) > 100) {
        $errors['leerling'] = "Leerlingnaam mag maximaal 100 tekens zijn.";
    }

    // CIJFER VALIDATIE
    $cijfer = filter_input(INPUT_POST, 'cijfer', FILTER_VALIDATE_FLOAT);
    if ($cijfer === false || $cijfer === null) {
        $errors['cijfer'] = "Cijfer moet een getal zijn.";
    } elseif ($cijfer < 1 || $cijfer > 10) {
        $errors['cijfer'] = "Cijfer moet tussen 1 en 10 liggen.";
    }

    // VAK VALIDATIE
    $vak = isset($_POST['vak']) ? htmlspecialchars(trim($_POST['vak'])) : '';
    if (empty($vak)) {
        $errors['vak'] = "Vak is verplicht.";
    } elseif (strlen($vak) > 100) {
        $errors['vak'] = "Vak mag maximaal 100 tekens zijn.";
    }

    // DOCENT VALIDATIE
    $docent = isset($_POST['docent']) ? htmlspecialchars(trim($_POST['docent'])) : '';
    if (empty($docent)) {
        $errors['docent'] = "Docentnaam is verplicht.";
    } elseif (strlen($docent) > 100) {
        $errors['docent'] = "Docentnaam mag maximaal 100 tekens zijn.";
    }

    // ===== STAP 4: CONTROLEER OF ER FOUTEN ZIJN =====
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['formData'] = [
            'leerling' => $leerling,
            'cijfer' => $cijfer,
            'vak' => $vak,
            'docent' => $docent
        ];
        header("Location: invoeren.php");
        exit();
    }

    // ===== STAP 5: GEGEVENS TOEVOEGEN AAN DATABASE =====
    try {
        $query = $db->prepare("INSERT INTO cijfersv2 (leerling, cijfer, vak, docent)
                               VALUES (:leerling, :cijfer, :vak, :docent)");

        $query->bindParam(':leerling', $leerling);
        $query->bindParam(':cijfer', $cijfer, PDO::PARAM_STR);
        $query->bindParam(':vak', $vak);
        $query->bindParam(':docent', $docent);

        if ($query->execute()) {
            $_SESSION['message'] = "✔ Het cijfer is succesvol toegevoegd.";
            $_SESSION['messageType'] = "success";

            unset($_SESSION['formData']);
            unset($_SESSION['errors']);

            header('Location: index.php');
            exit();
        }

    } catch (PDOException $e) {
        $_SESSION['errors'] = ['database' => "Databasefout: " . htmlspecialchars($e->getMessage())];
        header('Location: invoeren.php');
        exit();
    }

} // <-- DIT WAS DE ONTBREKENDE SLUIT-HAAK

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cijfer invoeren</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<a href="index.php">Terug naar overzicht</a>

<h2>Cijfer invoeren</h2>

<?php
session_start();

// Toon foutmeldingen
if (isset($_SESSION['errors'])) {
    foreach ($_SESSION['errors'] as $error) {
        echo "<p style='color:red;'><strong>$error</strong></p>";
    }
}

// Formulierdata terugzetten
$leerling = $_SESSION['formData']['leerling'] ?? '';
$cijfer   = $_SESSION['formData']['cijfer'] ?? '';
$vak      = $_SESSION['formData']['vak'] ?? '';
$docent   = $_SESSION['formData']['docent'] ?? '';

unset($_SESSION['errors']);
unset($_SESSION['formData']);
?>

<form method="POST" action="invoeren.php">

    <label>Leerling:</label><br>
    <input type="text" name="leerling" value="<?= htmlspecialchars($leerling) ?>"><br><br>

    <label>Cijfer:</label><br>
    <input type="number" step="0.1" name="cijfer" value="<?= htmlspecialchars($cijfer) ?>"><br><br>

    <label>Vak:</label><br>
    <input type="text" name="vak" value="<?= htmlspecialchars($vak) ?>"><br><br>

    <label>Docent:</label><br>
    <input type="text" name="docent" value="<?= htmlspecialchars($docent) ?>"><br><br>

    <button type="submit">Opslaan</button>

</form>

</body>
</html>
