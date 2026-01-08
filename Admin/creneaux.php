<?php
session_start();
if ($_SESSION['login'] == TRUE && $_SESSION['status'] == 'Active') {
    include("db_con/dbCon.php");

    // Connexion à la base de données
    $conn = connect();

    // Vérifiez si une demande de suppression a été faite
    if (isset($_GET['delete_id'])) {
        $id = $_GET['delete_id'];

        // Préparez la requête SQL pour supprimer le créneau
        $sql = "DELETE FROM creneaux WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                // Message de confirmation via JavaScript
                echo "<script>
                        alert('Le créneau a été supprimé avec succès !');
                        window.location.href = 'creneaux.php'; // Redirection après la suppression
                    </script>";
            } else {
                // Message d'erreur via JavaScript
                echo "<script>
                        alert('Erreur lors de la suppression : " . mysqli_error($conn) . "');
                        window.location.href = 'creneaux.php';
                    </script>";
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<script>
                    alert('Erreur lors de la préparation de la requête SQL.');
                    window.location.href = 'creneaux.php';
                </script>";
        }
    }

    mysqli_close($conn);

    // Si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $jour = $_POST['jour'];
        $heure_debut = $_POST['heure_debut'];
        $heure_fin = $_POST['heure_fin'];

        // Récupération de l'avocat ID depuis la session
        $avocat_id = $_SESSION['lawyer_id']; // Assurez-vous que cette variable est définie dans la session

        // Requête pour insérer le créneau
        $conn = connect(); // Connexion à la base de données
        $sql = "INSERT INTO creneaux (jour, heure_debut, heure_fin, avocat_id, disponible) 
                VALUES ('$jour', '$heure_debut', '$heure_fin', '$avocat_id', 1)";

        if (mysqli_query($conn, $sql)) {
            // Message JavaScript de confirmation
            echo "<script>
                    alert('Le créneau pour $jour de $heure_debut à $heure_fin a été ajouté avec succès !');
                    window.location.href = 'creneaux.php'; // Redirection après l'ajout
                </script>";
        } else {
            // Message d'erreur avec JavaScript
            echo "<script>
                    alert('Erreur lors de l\'insertion : " . mysqli_error($conn) . "');
                    window.location.href = 'creneaux.php';
                </script>";
        }

        mysqli_close($conn); // Fermeture de la connexion

          // Si un créneau doit être supprimé
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Lawyer Management - Gestion des créneaux</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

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
                <a href="" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary">Lawyer-management</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/upload/<?php echo $_SESSION['image'];?>" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0"><?php echo $_SESSION['first_Name'];?></h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="Avocat_dashboard.php" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="creneaux.php" class="nav-item nav-link active"><i class="fa fa-th me-2"></i>Mes créneaux</a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="img/upload/<?php echo $_SESSION['image'];?>" alt="" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex"><?php echo $_SESSION['first_Name'];?></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="..//logout.php" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            <!-- Page Content -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary rounded p-4">
                    <h1 class="mb-4">Gestion des créneaux horaires</h1>

                    <!-- Form for Adding Time Slots -->
                    <form id="creneau-form" class="mb-4" method="POST" action="creneaux.php">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="jour">Jour de la semaine :</label>
                                <select id="jour" name="jour" class="form-control" required>
                                    <option value="">Sélectionnez un jour</option>
                                    <option value="Lundi">Lundi</option>
                                    <option value="Mardi">Mardi</option>
                                    <option value="Mercredi">Mercredi</option>
                                    <option value="Jeudi">Jeudi</option>
                                    <option value="Vendredi">Vendredi</option>
                                    <option value="Samedi">Samedi</option>
                                    <option value="Dimanche">Dimanche</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="heure_debut">Heure de début :</label>
                                <input type="time" id="heure_debut" name="heure_debut" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="heure_fin">Heure de fin :</label>
                                <input type="time" id="heure_fin" name="heure_fin" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success mt-3">Ajouter le créneau</button>
                    </form>

                    <!-- Liste des créneaux horaires -->
                    <h2>Liste des créneaux disponibles</h2>
                    <table id="creneaux-table" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Jour</th>
                                <th>Heure de début</th>
                                <th>Heure de fin</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Requête pour récupérer les créneaux
                            $conn = connect();
                            $avocat_id = $_SESSION['lawyer_id']; // Récupération de l'avocat ID depuis la session
                            $query = "SELECT * FROM creneaux WHERE avocat_id = '$avocat_id'";
                            $result = mysqli_query($conn, $query);
                            
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['jour'] . "</td>";
                                echo "<td>" . $row['heure_debut'] . "</td>";
                                echo "<td>" . $row['heure_fin'] . "</td>";
                                // Bouton de suppression avec l'ID du créneau et la fonction de confirmation
                                echo "<td><button class='btn btn-danger' onclick='confirmDelete(" . $row['id'] . ")'>Supprimer</button></td>";
                                echo "</tr>";
                            }

                            mysqli_close($conn);
                            ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        <!-- Content End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
          
    </div>
     <!-- Footer -->
     <div class="container-fluid pt-4 px-4">
            <div class="bg-secondary rounded-top p-4">
                <div class="row">
                    <div class="col-12 col-sm-6 text-center text-sm-start">
                        &copy; <a href="#">Lawyer-management</a>, All Rights Reserved. 
                    </div>
                    <div class="col-12 col-sm-6 text-center text-sm-end">
                        Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                    </div>
                </div>
            </div>
        </div>
        <script type="text/javascript">
    function confirmDelete(id) {
        // Affiche une boîte de dialogue de confirmation
        if (confirm('Êtes-vous sûr de vouloir supprimer ce créneau ?')) {
            // Redirige vers la page PHP pour supprimer le créneau si l'utilisateur confirme
            window.location.href = 'creneaux.php?delete_id=' + id;
        }
    }
</script>

    <!-- JavaScript for form and table management -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

<?php
    } else {
        header('location:../login.php?deactivate');
    }
?>
