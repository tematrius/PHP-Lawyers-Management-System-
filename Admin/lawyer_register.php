<?php
	session_start();
	if($_SESSION['login']==TRUE AND $_SESSION['status']=='Active'){
		
		//session_start();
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
		<title>Log In here</title>
<style>
  .has-error .help-block {
  color: red;
}
  </style>
	</head>
	<body>
		<header class="customnav bg-success">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<nav class="navbar navbar-expand-lg ">
							<a class="navbar-brand cus-a" href="#">Lawyer Management System</a>
							<div class="collapse navbar-collapse" id="navbarSupportedContent">
								<ul class="navbar-nav ml-auto ">
									<li class="active">
										<a class="nav-link cus-a" href="index.php">Acceuil <span class="sr-only">(current)</span></a>
									</li>
									<li class="">
										<a class="nav-link cus-a" href="lawyers.php">Avocats</a><!--lawyers.html page-->
									</li>
									
									<li class="">
										<a class="nav-link cus-a" href="login.php">connexion</a>
									</li>
									<li class="nav-item dropdown">
										<a class="nav-link dropdown-toggle cus-a" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											Register
										</a>
										<div class="dropdown-menu" aria-labelledby="navbarDropdown">
											<a class="dropdown-item" href="lawyer_register.php">Inscription Avocat</a><!--redirect lawyer register page-->
											<a class="dropdown-item" href="user_register.php">Inscription Utlisateur</a><!--redirect user register page-->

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
				<h2>Bienvenue, Avocat ! <i class="fas fa-gavel"></i></h2><hr/>
    <h4>Prêt à rejoindre la révolution juridique ? <i class="fas fa-rocket"></i></h4>
</div>
					<div class="col-md-6">
						<form  action="lawyer_registation.php"  method="post" enctype="multipart/form-data"  id="validateForm">
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="fname">Prenom</label>
									<input type="text" class="form-control" id="first_Name" name="first_Name" placeholder="first name">
								</div>
								<div class="form-group col-md-6">
									<label for="lname">Nom</label>
									<input type="text" class="form-control" id="lname" name="last_Name" placeholder="last name">
								</div>
							</div>

							<div class="form-group">
								<label for="num">Numero de Contact</label>
								<input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="contact number">
							</div>
							<div class="form-group">
								<label for="email">Email</label>
								<input type="email" class="form-control" id="email" name="email" placeholder="email address">
							</div>
							<div class="form-group">
								<label for="Password">Mot de Passe</label>
								<input type="password" class="form-control" id="password" name="password" placeholder="password">
							</div>
							<div class="form-group">
								<label for="num">Image</label>
								<input type="file" class="form-control" name="fileToUpload" id="image" oninput="CheckValue(this);"  >
							</div>
							<div class="form-row"><label for="edu"><small>Indiquez votre dernière formation</small></label></div>
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="institute">Université / College Name</label>
									<input type="text" class="form-control" id="institute" name="university_College" placeholder="Institute name">
								</div>
								<div class="form-group col-md-3">
									<label for="degree">Degree</label>
									<select id="degree" name="degree" class="form-control">
										<option value=" " selected>choisir...</option>
										<option value="LLB">Licence</option>
										<option value="LLM">Master</option>
									</select>
								</div>
								<div class="form-group col-md-3">
									<label for="pyear">Année d'obtention</label>
									<select id="passing_year" name="passing_year" class="form-control">
										<option value=" " selected>choisir...</option>
										<option value="2000">2000</option>
										<option value="2001">2001</option>
										<option value="2002">2002</option>
										<option value="2003">2003</option>
										<option value="2004">2004</option>
										<option value="2005">2005</option>
										<option value="2006">2006</option>
										<option value="2007">2007</option>
										<option value="2008">2008</option>
										<option value="2009">2009</option>
										<option value="2010">2010</option>
										<option value="2011">2011</option>
										<option value="2012">2012</option>
										<option value="2013">2013</option>
										<option value="2014">2014</option>
										<option value="2015">2015</option>
										<option value="2016">2016</option>
										<option value="2017">2017</option>
										<option value="2018">2018</option>
										<option value="2019">2019</option>
										<option value="2016">2020</option>
										<option value="2017">2021</option>
										<option value="2018">2022</option>
										<option value="2019">2023</option>
									</select>
								</div>
							</div>
							<div class="form-row"><label for="edu"><small>Indiquez l'emplacement de votre cabinet </small></label></div>
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="address">Adresse complète</label>
									<input type="text" class="form-control" id="address" name="full_address" placeholder="full address">
								</div>
								<div class="form-group col-md-3">
									<label for="city">Ville</label>
									<select id="city" name="city" class="form-control">
										<option value=" " selected>Choose...</option>
										<option value="Kinshasa">Kinshasa</option>
										<option value="Lubumbashi">Lubumbashi</option>
										<option value="Goma">Goma</option>
										<option value="Matadi">Matadi</option>
										
								</select>
								</div>
								<div class="form-group col-md-3">
									<label for="zip">Zip code</label>
									<input type="text" class="form-control" id="zip" name="zip_code" placeholder="zip code">
								</div>
							</div>
							<div class="form-group">
								<label for="practise">Année de pratique</label>
								<select id="practise" name="practise_Length" class="form-control">
									<option value=" " selected>Choose...</option>
									<option value="1-5 Ans">1-5 Ans</option>
									<option value="6-10 Ans">6-10 Ans</option>
									<option value="11-15 Ans">11-15 Ans</option>
									<option value="16-20 Ans">16-20 Ans</option>
									<option value="Most Senior">Le plus senior</option>
								</select>
							</div>
							<div class="form-group">
								<!--a lawyer can choose 5 category at max-->
								<label for="speciality">Types de dossiers traités</label>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Affaire criminelle" id="crime">
									<label class="form-check-label" for="crime">
									Affaire criminelle
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Affaire civile" id="civil">
									<label class="form-check-label" for="civil">
									Affaire civile
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Juridiction de mandamus" id="civil">
									<label class="form-check-label" for="civil">
									Juridiction de mandamus
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Droit des sociétés" id="com">
									<label class="form-check-label" for="com">
									Droit des sociétés
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Droit des contrats" id="con">
									<label class="form-check-label"  for="con">
									Droit des contrats
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Affaire commerciale" id="comm">
									<label class="form-check-label" for="comm">
									Affaire commerciale
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]" value="Droit de la construction" id="cons">
									<label class="form-check-label" for="cons">
									Droit de la construction
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]" value="Technologies de l'information" id="it">
									<label class="form-check-label"  for="it">
									Technologies de l'information
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Droit de la famille" id="fam">
									<label class="form-check-label" for="fam">
									Droit de la famille
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Affaire religieuse" id="rel">
									<label class="form-check-label"  for="rel">
									Affaire religieuse
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Affaire d'investissement" id="inv">
									<label class="form-check-label" for="inv">
									Affaire d'investissement
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]" value="Droit du travail" id="lab">
									<label class="form-check-label" for="lab">
									Droit du travail
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Droit immobilier" id="prop">
									<label class="form-check-label" value="Labour Law" for="prop">
									Droit immobilier
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Affaire fiscale" id="tax">
									<label class="form-check-label"  for="tax">
									Affaire fiscale
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Autres" id="oth">
									<label class="form-check-label"  for="oth">
									Autres
									</label>
								</div>
							</div>
							<div class="form-group">
								<label for="practise">Ma Spécialitée</label>
								<select id="practise" name="speciality" class="form-control">
									<option value=" " selected>Choose...</option>
									<option value="Affaire criminelle">Affaire criminelle</option>
									<option value="Affaire civile">Affaire civile</option>
									<option value=" Juridiction de mandamus"> Juridiction de mandamus</option>
									<option value="Droit des sociétés">Droit des sociétés</option>
									<option value="Droit des contrats">Droit des contrats</option>
									<option value="Affaire commerciale">Affaire commerciale</option>
									<option value="Droit de la construction">Droit de la construction</option>
									<option value="Technologies de l'information">Technologies de l'information</option>
									<option value="Droit de la famille">Droit de la famille</option>
									<option value="Affaire religieuse">Affaire religieuse</option>
									<option value="Affaire d'investissement">Affaire d'investissement</option>
									<option value="Droit du travail">Droit du travail</option>
									<option value="Droit immobilier">Droit immobilier</option>
									<option value="Affaire fiscale">Affaire fiscale</option>

								</select>
							</div>
							<div class="form-group">
								<div class="form-check">

									<input id="accept" name="agree" type="checkbox" value="y" /><strong>J'accepte les termes et conditions</strong>
								</div>
							</div>
							<input name="post" type="submit" class="btn btn-block btn-success" value="Inscription" />
							<!--after signup redirect lawyer dashboard page-->
						</form>
					</div>
				</div>
			</div>
		</section>
		<footer class ="bg-success">
			<div class="container">
				<div class="row">
					<div class="col">
						<h5>Tous les droits réservés. 2024</h5>
					</div>
				</div>
			</div>
		</footer>



		<!-- Optional JavaScript -->
		<!-- jQuery -->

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
								message: 'Veuillez entrer votre prénom d\'\ une longueur minimale de 3 lettres'n,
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
								message: 'Veuillez entrer votre nom de famille d\'\une longueur minimale de 3 lettres.',
							},
							notEmpty: {
								message: 'Veuillez entrer votre nom.'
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
								message: 'The phone no must be a number'
							},
							notEmpty: {
								message: 'Please Enter your phone number'
							}
						}
					},
					fileToUpload: {
						validators: {
							notEmpty: {
								message: 'Please Upload Your Image'
							}
						}
					},
					university_College: {
						validators: {
							notEmpty: {
								message: 'Please Enter Your University or College'
							}
						}
					},
					degree: {
						validators: {
							notEmpty: {
								message: 'Choose your Degree'
							}
						}
					},
					passing_year: {
						validators: {
							notEmpty: {
								message: 'Choose Passing Year'
							}
						}
					},
					full_address: {
						validators: {
							notEmpty: {
								message: 'Please Upload Your Image'
							}
						}
					},
					zip_code: {
						validators: {
							stringLength: {
								min: 5,
								max:5,
								message: 'Zip Code Must be 4 Digit',
							},
							numeric: {
								message: 'Zip Code must be a number'
							},
							notEmpty: {
								message: 'Please Enter Zip Code'
							}
						}
					},
					city: {
						validators: {
							notEmpty: {
								message: 'Choose your user City'
							}
						}
					},
					agree: {
						validators: {
							notEmpty: {
								message: 'Please Check Terms & Conditions is required'
							}
						}
					},
					practise_Length: {
						validators: {
							notEmpty: {
								message: 'Choose your Practise Length'
							}
						}
					},
					'case_handle[]': {
						validators: {
							notEmpty: {
								message: 'Please Select Types of case handle'
							}
						}
					},
					speciality: {
						validators: {
							notEmpty: {
								message: 'Choose your Speciality'
							}
						}
					},
				}
			});

		</script>

	</body>
</html>
<?php
	}else 
	header('location:login.php?deactivate');
	
?>	