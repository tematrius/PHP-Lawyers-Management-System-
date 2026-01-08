<?php
session_start();
if ($_SESSION['login'] == TRUE && $_SESSION['status'] == 'Active') {
    include("db_con/dbCon.php");
    $conn = connect();

    // Requête pour récupérer les rendez-vous soumis et les informations des clients
    $sql = "SELECT 
                booking.booking_id, 
                booking.date, 
                booking.heure_debut, 
                booking.heure_fin,
                booking.description, 
                user.first_name AS client_first_name, 
                user.last_name AS client_last_name
            FROM booking 
            JOIN client ON booking.client_id = client.client_id
            JOIN user ON client.client_id = user.u_id  -- Liaison entre client et user via l'user_id
            WHERE booking.status = 'Soumis' 
            AND booking.lawyer_id = ?";  // Liaison avec l'avocat via lawyer_id

    $stmt = $conn->prepare($sql);

    // Vérifier si la requête SQL est valide
    if (!$stmt) {
        die("Erreur dans la requête SQL : " . $conn->error);  // Affiche l'erreur SQL si la requête échoue
    }

    // Liaison du paramètre lawyer_id (varchar) et exécution de la requête
    $stmt->bind_param("s", $_SESSION['lawyer_id']); // Assurez-vous que l'ID de l'avocat est stocké dans $_SESSION['lawyer_id']
    $stmt->execute();
    $result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Lawyer-management</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Sidebar -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="#" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary">Lawyer Management</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                <div class="position-relative">
                        <img class="rounded-circle" src="img/upload/<?php echo $_SESSION['image'];?>" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>                    <div class="ms-3">
                        <h6 class="mb-0"><?php echo $_SESSION['first_Name'];?></h6>
                        <span>Avocat</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="Avocat_dashboard.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="Avocat_rendez-vous.php" class="nav-item nav-link active"><i class="fa fa-calendar-alt me-2"></i>Rendez-vous</a>
                </div>
            </nav>
        </div>

        <!-- Content Start -->
        <div class="content">
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="d-none d-lg-inline-flex"><?php echo $_SESSION['first_Name']; ?></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="../logout.php" class="dropdown-item">Déconnexion</a>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary rounded p-4">
                    <h1>Gérer les rendez-vous</h1>

                    <h2>Rendez-vous en attente de confirmation</h2>
                    <div id="rendez_vous">
                        <table class="table table-dark table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Heure Début</th>
                                    <th>Heure Fin</th>
                                    <th>Client</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo $row['date']; ?></td>
                                        <td><?php echo $row['heure_debut']; ?></td>
                                        <td><?php echo $row['heure_fin']; ?></td>
                                        <td><?php echo $row['client_first_name'] . ' ' . $row['client_last_name']; ?></td>
                                        <td><?php echo $row['description']; ?></td>
                                        <td>
                                            <button class="btn btn-success" onclick="confirmerRdv('<?php echo $row['booking_id']; ?>')">Confirmer</button>
                                            <button class="btn btn-danger" onclick="annulerRdv('<?php echo $row['booking_id']; ?>')">Rejeter</button>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- JavaScript -->
        <script>
            function confirmerRdv(rdvId) {
                if (confirm('Êtes-vous sûr de vouloir confirmer ce rendez-vous ?')) {
                    window.location.href = 'confirmer_rdv.php?id=' + rdvId;
                }
            }

            function annulerRdv(rdvId) {
                if (confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?')) {
                    window.location.href = 'annuler_rdv.php?id=' + rdvId;
                }
            }
        </script>

    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

</body>
        <!-- Footer -->
        <div class="container-fluid pt-4 px-4">
            <div class="bg-secondary rounded-top p-4">
                <div class="row">
                    <div class="col-12 text-center">
                        &copy; <a href="#">Lawyer Management</a>, Tous droits réservés.
                    </div>
                </div>
            </div>
        </div>
</html>

<?php
    $stmt->close();
    $conn->close();
} else {
    header('location:../login.php?deactivate');
    exit();
}
?>
