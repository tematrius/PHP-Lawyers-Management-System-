<?php
session_start();
if ($_SESSION['login'] == TRUE && $_SESSION['status'] == 'Active') {
    include("db_con/dbCon.php");
    $conn = connect();

    if (isset($_GET['id'])) {
        $booking_id = $_GET['id'];

        // Mettre à jour le statut du rendez-vous en "Annulé"
        $sql = "UPDATE booking SET status = 'En attente' WHERE booking_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);

        if ($stmt->execute()) {
            // Rediriger vers la page des rendez-vous après annulation
            header('Location: Avocat_booking.php');
        } else {
            echo "Erreur lors de l'annulation du rendez-vous.";
        }

        $stmt->close();
        $conn->close();
    }
} else {
    header('location:../login.php?deactivate');
    exit();
}
?>
