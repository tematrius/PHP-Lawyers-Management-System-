<?php
session_start();
if ($_SESSION['login'] == TRUE && $_SESSION['status'] == 'Active') {
    include("db_con/dbCon.php");
    $conn = connect();

    // Filtrer par date si une date est sélectionnée
    $selected_date = isset($_GET['date']) ? $_GET['date'] : null;

    // Requête SQL pour récupérer les rendez-vous confirmés
    $sql = "SELECT 
                booking.booking_id, 
                booking.date, 
                booking.heure_debut, 
                booking.heure_fin, 
                user.first_Name AS client_first_name, 
                user.last_Name AS client_last_name
            FROM booking 
            JOIN client ON booking.client_id = client.client_id
            JOIN user ON client.client_id = user.u_id
            WHERE booking.status = 'Confirmé' 
            AND booking.lawyer_id = ?";

    // Ajout d'une clause pour filtrer par date si une date est choisie
    if ($selected_date) {
        $sql .= " AND booking.date = ?";
    }

    $stmt = $conn->prepare($sql);

    // Vérification et liaison des paramètres
    if ($selected_date) {
        $stmt->bind_param("ss", $_SESSION['lawyer_id'], $selected_date);
    } else {
        $stmt->bind_param("s", $_SESSION['lawyer_id']);
    }

    $stmt->execute();
    $result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Rendez-vous Confirmés</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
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
                    </div>                    
                    <div class="ms-3">
                        <h6 class="mb-0"><?php echo $_SESSION['first_Name'];?></h6>
                        <span>Avocat</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="Avocat_dashboard.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="Avocat_booking.php" class="nav-item nav-link"><i class="fa fa-calendar-alt me-2"></i>Reservations</a>
                    <a href="" class="nav-item nav-link active"><i class="fa fa-check me-2"></i>Rendez-vous Confirmés</a>
                </div>
            </nav>
        </div>

        <!-- Content Start -->
        <div class="content">
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
            <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-user-edit"></i></h2>
                </a>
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
                    <h1>Rendez-vous Confirmés</h1>

                    <!-- Formulaire pour le filtre de date -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>Filtrer les rendez-vous par date :</h4>
                        <form method="GET" action="">
                            <input type="date" name="date" value="<?php echo $selected_date; ?>" class="form-control">
                            <button type="submit" class="btn btn-primary mt-2">Filtrer</button>
                        </form>
                    </div>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Heure Début</th>
                                <th>Heure Fin</th>
                                <th>Client</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $row['date']; ?></td>
                                    <td><?php echo $row['heure_debut']; ?></td>
                                    <td><?php echo $row['heure_fin']; ?></td>
                                    <td><?php echo $row['client_first_name'] . ' ' . $row['client_last_name']; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- JavaScript Files -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
    </div>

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
</body>
</html>

<?php
    $stmt->close();
    $conn->close();
} else {
    header('location:../login.php?deactivate');
    exit();
}
?>
