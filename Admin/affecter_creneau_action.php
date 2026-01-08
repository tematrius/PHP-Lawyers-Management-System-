<?php
session_start();

if ($_SESSION['login'] == TRUE && $_SESSION['status'] == 'Active') {
    include("db_con/dbCon.php");
    $conn = connect();

    // Vérifier que les champs nécessaires sont fournis par le formulaire
    if (isset($_POST['demande_id']) && isset($_POST['creneau'])) {
        $demande_id = $_POST['demande_id'];
        $creneau_id = $_POST['creneau'];

        // Récupérer les heures de début et fin pour le créneau sélectionné
        $sql_creneau = "SELECT heure_debut, heure_fin FROM creneaux WHERE id = ? AND disponible = 1";
        $stmt_creneau = $conn->prepare($sql_creneau);
        $stmt_creneau->bind_param("i", $creneau_id);
        $stmt_creneau->execute();
        $stmt_creneau->bind_result($heure_debut, $heure_fin);
        $stmt_creneau->fetch();
        $stmt_creneau->close();

        // Assurer que les heures de début et de fin sont valides
        if ($heure_debut && $heure_fin) {
            // Récupérer la date du rendez-vous en cours
            $sql_rdv_date = "SELECT date FROM booking WHERE booking_id = ?";
            $stmt_rdv_date = $conn->prepare($sql_rdv_date);
            $stmt_rdv_date->bind_param("i", $demande_id);
            $stmt_rdv_date->execute();
            $stmt_rdv_date->bind_result($rdv_date);
            $stmt_rdv_date->fetch();
            $stmt_rdv_date->close();

            // Vérifier les conflits de rendez-vous pour la même date, heure_debut et heure_fin
            $sql_conflict = "SELECT * FROM booking 
                             WHERE date = ? 
                             AND heure_debut = ? 
                             AND heure_fin = ? 
                             AND booking_id != ? 
                             AND status = 'Soumis'";
            $stmt_conflict = $conn->prepare($sql_conflict);
            $stmt_conflict->bind_param("ssss", $rdv_date, $heure_debut, $heure_fin, $demande_id);
            $stmt_conflict->execute();
            $result_conflict = $stmt_conflict->get_result();

            if ($result_conflict->num_rows > 0) {
                // Conflit détecté
                echo "<script>alert('Conflit détecté : Un autre rendez-vous existe déjà pour ce créneau.'); window.location.href = 'Admin_dashboard.php';</script>";
            } else {
                // Mettre à jour les champs heure_debut, heure_fin et status dans la table booking
                $sql_update = "UPDATE booking SET heure_debut = ?, heure_fin = ?, status = 'Soumis' WHERE booking_id = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("ssi", $heure_debut, $heure_fin, $demande_id);

                if ($stmt_update->execute()) {
                    // Message de succès
                    echo "<script>alert('Affectation réussie!'); window.location.href = 'Admin_dashboard.php';</script>";
                } else {
                    // Erreur lors de la mise à jour
                    echo "Erreur lors de la mise à jour : " . $conn->error;
                }
                $stmt_update->close();
            }

            $stmt_conflict->close();
        } else {
            echo "Créneau non valide ou déjà occupé.";
        }
    } else {
        echo "Paramètres manquants.";
    }

    $conn->close();
} else {
    header('location:../login.php?deactivate');
    exit();
}
?>
