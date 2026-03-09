<?php
session_start();
include 'connect.php';

// Check of er een ID is meegegeven
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['errors'] = ['Geen ID opgegeven om te verwijderen.'];
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']); // Veilig maken

try {
    // Bereid de delete-query voor
    $query = $db->prepare("DELETE FROM cijfersv2 WHERE id = :id");
    $query->bindParam(':id', $id, PDO::PARAM_INT);

    if ($query->execute()) {
        $_SESSION['message'] = "✔ Record succesvol verwijderd.";
        $_SESSION['messageType'] = "success";
    } else {
        $_SESSION['errors'] = ['Kon record niet verwijderen.'];
    }

} catch (PDOException $e) {
    $_SESSION['errors'] = ['Databasefout: ' . htmlspecialchars($e->getMessage())];
}

header("Location: index.php");
exit();
?>
