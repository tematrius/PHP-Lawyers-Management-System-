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
		<title>Log In here</title>
		<style>
  .has-error .help-block {
  color: red;
}
  </style>
		
	</head>
	<header class="customnav">
		<div class="container">
				<body>
				<div class="row">
					<div class="col-md-12">
						<nav class="navbar navbar-expand-lg ">
							<a class="navbar-brand cus-a" href="#">Lawyer Management System</a>
							<div class="collapse navbar-collapse" id="navbarSupportedContent">
								<ul class="navbar-nav ml-auto ">
									<li class="active">
										<a class="nav-link cus-a" href="index.php">Accueil <span class="sr-only">(current)</span></a>
									</li>
									<li class="">
										<a class="nav-link cus-a" href="lawyers.php">Avocats</a><!--lawyers.html page-->
									</li>
									
									<li class="">
										<a class="nav-link cus-a" href="login.php">Connexion</a>
									</li>
									<li class="nav-item dropdown">
										<a class="nav-link dropdown-toggle cus-a" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											Register
										</a>
										<div class="dropdown-menu" aria-labelledby="navbarDropdown">
											
											<a class="dropdown-item" href="user_register.php">Inscription Utilisateur</a><!--redirect user register page-->
											
										</div>
									</li>
									
									
								</ul>
								
							</div>
						</nav>
					</div>
				</div>
			</div>
		</header>
		<section class="registerform">
			<div class="container">
				<div class="row">
					<div class="col-md-6">
					<h2>Bienvenue, utilisateur ! <i class="fas fa-gavel"></i></h2><hr/>
    <h4>Inscrivez-vous ici pour trouver des avocats adaptés. <i class="fas fa-rocket"></i></h4>
</div>
				
					<div class="col-md-6">
						<form action="user_registation.php" method="POST" enctype="multipart/form-data" id="validateForm">
							
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="fname">Prenom</label>
									<input type="text" class="form-control" name="first_Name"  id="first_Name" placeholder="first name">
								</div>
								<div class="form-group col-md-6">
									<label for="lname">Nom</label>
									<input type="text" class="form-control" name="last_Name"  id="last_Name" placeholder="last name">
								</div>
							</div>
							<div class="form-group">
								<label for="email">Email</label>
								<input type="email" class="form-control" name="email" id="email" placeholder="email address">
							</div>
							<div class="form-group">
								<label for="Password">Mot de passe</label>
								<input type="password" class="form-control" name="password" id="password" placeholder="Password">
							</div>
							<div class="form-group">
								<label for="num">Numero de Contact</label>
								<input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="contact number">
							</div>
							<div class="form-group">
								<label for="num">Image</label>
								<input type="file" class="form-control" name="fileToUpload" id="image" oninput="CheckValue(this);"  >
							</div>
							
							<div class="form-row"><label for="edu"><small>Put Your address here </small></label></div>
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="address">Adresse complète</label>
									<input type="text" class="form-control" name="full_address" id="full_address" placeholder="full address">
								</div>
								<div class="form-group col-md-3">
									<label for="city">Ville</label>
									<select id="city" name="city" class="form-control">
										<option value=" " selected>Choisir...</option>
										<option value="Kinshasa">Kinshasa</option>
										<option value="Lubumbashi">Lubumbashi</option>
										<option value="Goma">Goma</option>
										<option value="Matadi">Matadi</option>
									</select>
								</div>
								<div class="form-group col-md-3">
									<label for="zip">Zip code</label>
									<input type="text" class="form-control" name="zip_code" id="zip_code" placeholder="zip code">
								</div>
							</div>
							
							
							<div class="form-group">
								<div class="form-check">
									
									<input id="accept" name="agree" type="checkbox" value="y" /><strong>Je suis d'accord aver les termes & conditions </strong>
								</div>
							</div>
							<input name="post" type="submit" class="btn btn-block btn-success" value="Register" />
							
						</form>
					</div>
				</div>
			</div>
		</section>
		
	<footer class="">
		<div class="container">
			<div class="row">
				<div class="col">
					<h5>Tous les droits reservés. 2024</h5>
				</div>
			</div>
		</div>
	</footer>
	<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js" integrity="sha384-smHYKdLADwkXOn1EmN1qk/HfnUcbVRZyYmZ4qpPea6sjB/pTJ0euyQp0Mk8ck+5T" crossorigin="anonymous"></script>
	<script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
	<script src='http://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js'></script>
	<script src='http://cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js'></script>
	
	<script>
		$('#validateForm').bootstrapValidator({
			feedbackIcons: {
				valid: 'glyphicon glyphicon-ok',
				validating: 'glyphicon glyphicon-refresh'
			},
			fields: {
				first_Name: {
					validators: {
						stringLength: {
							min: 3,
							message: 'Veuillez entrer votre prénom d'au moins 3 lettres.',
						},
						notEmpty: {
							message: 'Veuillez entrer votre prénom.'
						}
					}
					},
					last_Name: {
						validators: {
							stringLength: {
								min: 3,
								message: 'Veuillez entrer votre nom de famille d'au moins 3 lettres.',
							},
							notEmpty: {
								message: 'Veuillez entrer votre nom de famille.'
							}
						}
					},
					email: {
						validators: {
							notEmpty: {
								message: 'Veuillez entrer votre adresse e-mail.'
							},
							emailAddress: {
								message: 'Veuillez entrer une adresse e-mail valide.'
							}
						}
					},
					contact_number: {
						validators: {
							stringLength: {
								min: 11,
								max:11,
								message: 'Le numéro de contrat doit comporter 11 chiffres.',
							},
							numeric: {
								message: 'Le numéro de téléphone doit être un nombre.'
							},
							notEmpty: {
								message: 'Veuillez entrer votre numéro de téléphone.'
							}
						}
					},
					fileToUpload: {
						validators: {
							notEmpty: {
								message: 'Veuillez télécharger votre image.'
							}
						}
					},
					full_address: {
						validators: {
							notEmpty: {
								message: 'Veuillez télécharger votre image.'
							}
						}
					},
					zip_code: {
						validators: {
							stringLength: {
								min: 5,
								max:5,
								message: 'Le code postal doit comporter 4 chiffres',
							},
							numeric: {
								message: 'Le code postal doit être un nombre'
							},
							notEmpty: {
								message: 'Veuillez entrer le code postal'
							}
						}
					},
					city: {
						validators: {
							notEmpty: {
								message: 'Choisissez votre ville'
							}
						}
					},
					agree: {
						validators: {
							notEmpty: {
								message: 'Veuillez cocher les termes et conditions '
							}
						}
					},
				}
			});
			
		</script>
		
	</body>
</html>
