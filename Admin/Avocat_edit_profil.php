<?php
	session_start();
	if($_SESSION['login']==TRUE AND $_SESSION['status']=='Active'){
		
		//session_start();
		include("db_con/dbCon.php");
		
	?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DarkPan - Bootstrap 5 Admin Template</title>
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
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary">Lawyer-management</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Tematrius</h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="Admin_dashboard.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Elements</a>
                       
                    </div>
                    <a href="Avocat_edit_profil.php" class="nav-item nav-link"><i class="fa fa-th me-2"></i>Editer profil</a>
                    <a href="form.html" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Forms</a>
                    <a href="table.html" class="nav-item nav-link"><i class="fa fa-table me-2"></i>Tables</a>
                    <a href="chart.php" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>Charts</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>Profil</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="Avocat_edit_profil.php" class="dropdown-item">Editer profil</a>
                            <a href="Avocat_edit_pass.php" class="dropdown-item">Editer Mot de passe</a>
                            <a href="404.html" class="dropdown-item">404 Error</a>
                            <a href="blank.html" class="dropdown-item">Blank Page</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-user-edit"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control bg-dark border-0" type="search" placeholder="Search">
                </form>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-envelope me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Message</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all message</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-bell me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Notificatin</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Profile updated</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">New user added</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Password changed</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all notifications</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">Tematrius</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">My Profile</a>
                            <a href="#" class="dropdown-item">Settings</a>
                            <a href="..//logout.php" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <style>
<style>
  .form-label {
    font-weight: bold; /* Accentuer les labels */
    font-size: 16px; /* Agrandir la taille de la police */
    color: #333; /* Utiliser une couleur visible */
    margin-bottom: 8px; /* Ajouter de l'espacement en bas des labels */
  }

  .form-control, .form-select {
    margin-top: 4px; /* Ajouter un petit espace entre le label et l'input */
  }

  h5 {
    margin-top: 20px; /* Ajouter de l'espace avant les sections */
    font-size: 18px; /* Accentuer les titres de section */
  }
</style>

<section class="bookingrqst">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="widget-header bg-primary text-white p-3 rounded mb-4">
                    <h4 class="mb-0"><i class="icon-th-list"></i> Modifier Votre Profil</h4>
                    <?php if (isset($_GET['ok'])) { ?>
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <strong>Succès!</strong> Votre profil a été mis à jour avec succès.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } ?>
                </div>

                <!-- Formulaire de profil -->
                <?php
                    $a = $_SESSION['lawyer_id'];
                    $conn = connect();
                    $result = mysqli_query($conn, "SELECT * FROM user,lawyer WHERE user.u_id=lawyer.lawyer_id AND user.status='Active' AND user.u_id='$a'");
                    while($row = mysqli_fetch_array($result)) {
                ?>
                <div class="widget-content bg-light p-4 rounded shadow-sm">
                    <form action="save_lawyer_edit_Profile.php" method="post" enctype="multipart/form-data" id="validateForm">
                        <!-- Informations Personnelles -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="first_Name" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="first_Name" name="first_Name" value="<?php echo $row['first_Name']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_Name" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="last_Name" name="last_Name" value="<?php echo $row['last_Name']; ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $row['email']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contact_number" class="form-label">Numéro de Contact</label>
                                <input type="text" class="form-control" id="contact_number" name="contact_number" value="<?php echo $row['contact_Number']; ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="image" class="form-label">Image de Profil</label>
                                <input type="file" class="form-control" name="fileToUpload" id="image" accept="image/*">
                            </div>
                        </div>

                        <!-- Informations Académiques -->
                        <h5>Informations Académiques</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="university_College" class="form-label">Université / Nom de l'institution</label>
                                <input type="text" class="form-control" id="university_College" name="university_College" value="<?php echo $row['university_College']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="degree" class="form-label">Diplôme</label>
                                <select id="degree" name="degree" class="form-select" required>
                                    <option value="" selected>Choisir...</option>
                                    <option value="Licence" <?php if ($row['degree'] == 'LLB') echo 'selected'; ?>>Licence</option>
                                    <option value="Master" <?php if ($row['degree'] == 'LLM') echo 'selected'; ?>>Master</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="passing_year" class="form-label">Année d'obtention</label>
                                <select id="passing_year" name="passing_year" class="form-select" required>
                                    <option value="" selected>Choisir...</option>
                                    <?php for ($i = 2000; $i <= date('Y'); $i++) { ?>
                                        <option value="<?php echo $i; ?>" <?php if ($row['passing_year'] == $i) echo 'selected'; ?>><?php echo $i; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <!-- Localisation -->
                        <h5>Localisation</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="full_address" class="form-label">Adresse Complète</label>
                                <input type="text" class="form-control" id="full_address" name="full_address" value="<?php echo $row['full_address']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">Ville</label>
                                <select id="city" name="city" class="form-select" required>
                                    <option value="" selected>Choisir...</option>
                                    <option value="Kinshasa" <?php if ($row['city'] == 'Kinshasa') echo 'selected'; ?>>Kinshasa</option>
                                    <option value="Lubumbashi" <?php if ($row['city'] == 'Lubumbashi') echo 'selected'; ?>>Lubumbashi</option>
                                    <option value="Goma" <?php if ($row['city'] == 'Goma') echo 'selected'; ?>>Goma</option>
                                    <option value="Matadi" <?php if ($row['city'] == 'Matadi') echo 'selected'; ?>>Matadi</option>
                                </select>
                            </div>
                        </div>

                        <!-- Expérience Professionnelle -->
                        <h5>Expérience Professionnelle</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="practise_Length" class="form-label">Années de Pratique</label>
                                <select id="practise_Length" name="practise_Length" class="form-select" required>
                                    <option value="" selected>Choisir...</option>
                                    <option value="1-5 years" <?php if ($row['practise_Length'] == '1-5 years') echo 'selected'; ?>>1-5 ans</option>
                                    <option value="6-10 years" <?php if ($row['practise_Length'] == '6-10 years') echo 'selected'; ?>>6-10 ans</option>
                                    <option value="11-15 years" <?php if ($row['practise_Length'] == '11-15 years') echo 'selected'; ?>>11-15 ans</option>
                                    <option value="16-20 years" <?php if ($row['practise_Length'] == '16-20 years') echo 'selected'; ?>>16-20 ans</option>
                                    <option value="Most Senior" <?php if ($row['practise_Length'] == 'Most Senior') echo 'selected'; ?>>Plus de 20 ans</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="speciality" class="form-label">Spécialité</label>
                                <select id="speciality" name="speciality" class="form-select" required>
                                    <option value="" selected>Choisir...</option>
                                    <option value="Criminal Law" <?php if ($row['speciality'] == 'Criminal Law') echo 'selected'; ?>>Droit Pénal</option>
                                    <option value="Civil Law" <?php if ($row['speciality'] == 'Civil Law') echo 'selected'; ?>>Droit Civil</option>
                                    <!-- Ajouter d'autres spécialités ici -->
                                </select>
                            </div>
                        </div>

                        <!-- Bouton de soumission -->
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="update" class="btn btn-primary btn-block">Mettre à Jour le Profil</button>
                        </div>
                    </form>
                </div>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
</section>



    


            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Your Site Name</a>, All Right Reserved. 
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                            <br>Distributed By: <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
                        </div>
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
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
<?php
	}else
	header('location:../login.php?deactivate');
    
?>	