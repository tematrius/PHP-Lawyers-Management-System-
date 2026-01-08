<?php
	session_start();
	if($_SESSION['login']==TRUE AND $_SESSION['status']=='Active'){
		
		include("db_con/dbCon.php");
        $conn = connect();

        // Vérifier que les paramètres GET sont définis
        if (!isset($_GET['demande_id']) || !isset($_GET['lawyer_id'])) {
            echo "Paramètres manquants.";
            exit();
        }
    
        // Récupérer les IDs depuis l'URL (en tant que chaînes de caractères)
        $demande_id = $_GET['demande_id'];
        $lawyer_id = $_GET['lawyer_id'];
    
        // Vérifier que les valeurs ne sont pas vides
        if (empty($demande_id) || empty($lawyer_id)) {
            echo "Données invalides.";
            exit();
        }
    
        // Requête pour récupérer les créneaux disponibles de l'avocat
        $query = "SELECT id, heure_debut, heure_fin , jour 
                  FROM creneaux 
                  WHERE avocat_id = ? AND disponible = 1";
    
        // Préparer la requête
        $stmt = $conn->prepare($query);
    
        // Vérifier si la requête a été préparée correctement
        if ($stmt === false) {
            // Afficher l'erreur SQL
            echo "Erreur lors de la préparation de la requête SQL : " . $conn->error;
            exit();
        }
    
        // Associer les paramètres en tant que chaîne (s pour VARCHAR)
        $stmt->bind_param("s", $lawyer_id);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows > 0) {
            // Continuer avec l'affichage des créneaux dans votre formulaire

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
    <title>Affecter un créneau - Administrateur</title>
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
        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary">Lawyer-management</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/upload/20231027200351_5b8f3d9f30460aeedbe6a235e2d001d3.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Tematrius</h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="Admin_dashboard.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="calendar_admin.php" class="nav-item nav-link"><i class="fa fa-th me-2"></i>Agenda cabinet</a>
                    <a href="Admin_avocat.php" class="nav-item nav-link"><i class="fa fa-table me-2"></i>Avocats</a>
                    <a href="Admin_utilisateur" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>Clients</a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="#" class="sidebar-toggler flex-shrink-0"><i class="fa fa-bars"></i></a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="img/upload/20231027200351_5b8f3d9f30460aeedbe6a235e2d001d3.jpg" alt="" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">Tematrius</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">Mon Profil</a>
                            <a href="#" class="dropdown-item"></a>
                            <a href="..//logout.php" class="dropdown-item">Deconnexion</a>
                        </div>                        
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            <!-- Form to Assign Time Slot Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary text-center rounded p-4">
                    <h1>Affecter un créneau pour la demande</h1>

                    <!-- Formulaire d'affectation de créneau -->
                    <form action="affecter_creneau_action.php" method="POST">
                        <input type="hidden" name="demande_id" value="<?php echo htmlspecialchars($_GET['demande_id']); ?>"> <!-- Use the actual demande_id -->
                        <div class="form-group">
                            <label for="creneau" class="form-label">Sélectionner un créneau disponible :</label>
                            <select id="creneau" name="creneau" class="form-select">
                                <?php
                                // Afficher les créneaux disponibles dans le menu déroulant
                                while ($row = $result->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($row['id']) . '"> '.($row['jour']).' ' . htmlspecialchars($row['heure_debut']) . ' - ' . htmlspecialchars($row['heure_fin']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Affecter le créneau</button>
                    </form>

                </div>
            </div>
            <!-- Form to Assign Time Slot End -->

            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">&copy; <a href="#">Your Site Name</a>,Tous les droits réservés.</div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">Designed By <a href="https://htmlcodex.com">Mashika</a></div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

<?php
    } else {
        echo "Aucun créneau disponible.";
    }
	}else
	header('location:../login.php?deactivate');
?>	
