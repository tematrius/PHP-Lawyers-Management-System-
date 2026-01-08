<?php
	session_start();
	
	include("db_con/dbCon.php");
	
?>
<!doctype html>
<html lang="en">
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		
		<!-- Bootstrap CSS -->
		<!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" integrity="sha384-WskhaSGFgHYWDcbwN70/dfYBj47jz9qbsMId/iRN3ewGhXQFZCSftd1LZCfmhktB" crossorigin="anonymous"> -->
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
		<link rel="stylesheet" href="css/all.css">
		<link rel="stylesheet" href="css/bootstrap.css">
		<link rel="stylesheet" href="css/style.css">
		<link rel="stylesheet" href="css/media.css">
		<title>Lawyer Management System</title>
	</head>
	<body>
		<header class="customnav">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<nav class="navbar navbar-expand-lg ">
							<a class="navbar-brand cus-a" href="index.php">Lawyer Management System</a>
							<div class="collapse navbar-collapse" id="navbarSupportedContent">
								<ul class="navbar-nav ml-auto ">
									<li class="active">
										<a class="nav-link cus-a" href="index.php">Acceuil <span class="sr-only">(current)</span></a>
									</li>
									<li class="">
										<a class="nav-link cus-a" href="lawyers.php">Avocats</a><!--lawyers.html page-->
									</li>
									
									<?php if(isset($_SESSION['login']) && $_SESSION['login'] == TRUE){ ?>
										<li class="">
											<a class="nav-link cus-a" href="user_dashboard.php">Dashboard</a>
										</li>
										<li class="">
											<a class="nav-link cus-a" href="logout.php">Deconnexion</a>
										</li>
										<?php }else{ ?>
										<li class="">
											<a class="nav-link cus-a" href="login.php">Connexion</a>
										</li>
										<li class="nav-item dropdown">
											<a class="nav-link dropdown-toggle cus-a" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
												Inscription
											</a>
											<div class="dropdown-menu" aria-labelledby="navbarDropdown">
												<a class="dropdown-item" href="lawyer_register.php">Inscription Avocat</a><!--redirect lawyer register page-->
												<a class="dropdown-item" href="user_register.php">Inscription Utilisateur</a><!--redirect user register page-->
											</div>
										</li>
									<?php }?>
								</ul>
							</div>
						</nav>
					</div>
				</div>
			</div>
		</header>
		<section>
			<div class="banner">
				<div class="container">
					<div class="row">
						<div class="col-md">
							<div class="banner_content">
							<h1>Decouvre l'avocat idéal ici !</h1>
    <p>Votre parcours juridique commence maintenant.</p>
	<br>

    <a href="lawyers.php" class="btn-lg cusbutton">Trouve un Avocat</a>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		</section>
		<br>
		<br>
		

		
		<section class="aboutus">
			<div class="container">
				<div class="row">
					<div class="col-md-6 ml-auto">
						<h1>Apropos de Nous</h1>
						<p>Bienvenue dans notre système de gestion des avocats, où nous vous donnons le contrôle. Notre plateforme est conçue pour rendre le processus juridique aussi simple que possible. Nous avons créé un espace où vous, l'utilisateur, pouvez parcourir, choisir et prendre rendez-vous avec les avocats qui correspondent le mieux à vos besoins uniques. C'est votre parcours juridique, à votre manière, et nous sommes là pour le rendre fluide. Faites-nous confiance pour vous connecter avec l'expertise juridique dont vous avez besoin, au moment où vous en avez le plus besoin.</p>
						
					</div>
					<div class="col-md-6">
    <div class="contact-us-bar">
        <h1 class="contact-header">Nos Coordonnées</h1>
        <div class="contact-details">
            <p><i class="fas fa-map-marker-alt"></i> Address: D-18, Block-4</p>
            <p><i class="fas fa-phone"></i> Phone: +9234-332-08987</p>
            <p><i class="fas fa-envelope"></i> Email: Cabinet@contact.com</p>
            <p><i class="fas fa-headset"></i> Customer Support: 021-58585-3</p>
            <p><i class="far fa-clock"></i> Heures Ouvrables: 9am-4pm</p>
        </div>
    </div>
</div>
				</div>
			</div>
		</section>
		<br>
		<br>
		<footer class="">
			<div class="container">
				<div class="row">
					<div class="col">
						<h5>Tous les droits réservés . 2024</h5>
					</div>
				</div>
			</div>
		</footer>
		<!-- Optional JavaScript -->
		<!-- jQuery -->
		
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js" integrity="sha384-smHYKdLADwkXOn1EmN1qk/HfnUcbVRZyYmZ4qpPea6sjB/pTJ0euyQp0Mk8ck+5T" crossorigin="anonymous"></script>
	</body>
</html>
