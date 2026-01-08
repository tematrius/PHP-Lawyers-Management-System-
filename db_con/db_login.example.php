<?php
/**
 * Database Login Configuration Example
 * 
 * Copiez ce fichier vers db_login.php et modifiez selon votre configuration
 */

function connect($setup = FALSE){
	// Configuration de la base de données
	$servername = "localhost";
	$username = "root";
	$password = "";
	$database = "lawyermanagement";

	// Création de la connexion
	if($setup)
		$con = new mysqli($servername, $username, $password);
	else
		$con = new mysqli($servername, $username, $password, $database);

	// Vérification de la connexion
	if ($con->connect_error) {
		die("Connection failed: " . $con->connect_error);
	}
	
	$con->set_charset("utf8mb4");
	return $con;
}
?>
