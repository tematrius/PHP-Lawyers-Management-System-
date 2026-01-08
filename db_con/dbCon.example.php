<?php
/**
 * Database Configuration Example
 * 
 * Copiez ce fichier vers dbCon.php et modifiez les valeurs selon votre configuration
 * 
 * IMPORTANT: Ne committez JAMAIS le fichier dbCon.php avec vos vraies credentials!
 */

function connect($setup = FALSE){
	// Configuration de la base de données
	$servername = "localhost";      // Hôte de la base de données (généralement localhost)
	$username = "root";             // Nom d'utilisateur MySQL (changez si nécessaire)
	$password = "";                 // Mot de passe MySQL (ajoutez votre mot de passe ici)
	$database = "lawyermanagement"; // Nom de la base de données

	// Création de la connexion
	if($setup)
		$con = new mysqli($servername, $username, $password);
	else
		$con = new mysqli($servername, $username, $password, $database);

	// Vérification de la connexion
	if ($con->connect_error) {
		die("Connection failed: " . $con->connect_error);
	}
	
	// Configuration de l'encodage UTF-8
	$con->set_charset("utf8mb4");
	
	return $con;
}

/**
 * CONFIGURATION POUR DIFFÉRENTS ENVIRONNEMENTS
 * 
 * Pour la production, utilisez:
 * $servername = "votre-serveur-prod.com";
 * $username = "votre_user_prod";
 * $password = "mot_de_passe_fort_et_securise";
 * $database = "lawyermanagement_prod";
 * 
 * Activez aussi la gestion d'erreurs appropriée:
 * mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
 */
?>
