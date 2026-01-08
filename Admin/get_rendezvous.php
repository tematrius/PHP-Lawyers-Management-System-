<?php
// get_rendezvous.php
session_start();
if ($_SESSION['login'] == TRUE && $_SESSION['status'] == 'Active') {
    include("db_con/dbCon.php");
    $conn = connect();

    if (isset($_GET['date'])) {
        $date = $_GET['date'];
        $sql = "SELECT 
                booking.booking_id, 
                booking.date, 
                booking.heure_debut, 
                booking.heure_fin,
                booking.description,
                booking.lawyer_id,
                booking.client_id


            FROM booking 

             WHERE date = '$date' AND status = 'Confirmé'";
        $result = $conn->query($sql);

        $rendezvous = [];
        while ($row = $result->fetch_assoc()) {
            $rendezvous[] = $row;
        }

        echo json_encode($rendezvous);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
?>
