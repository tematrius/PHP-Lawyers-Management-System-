<?php
session_start();
if ($_SESSION['login'] == TRUE && $_SESSION['status'] == 'Active') {
    include("db_con/dbCon.php");
    $conn = connect();

    if (isset($_GET['id'])) {
        $booking_id = $_GET['id'];

        // Mettre à jour le statut du rendez-vous
        $sql = "UPDATE booking SET status = 'Confirmé' WHERE booking_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);

        if ($stmt->execute()) {
            header('Location: Avocat_booking.php');
       
        }
    }
}