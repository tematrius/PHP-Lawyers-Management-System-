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
			<style>

			</style>
			<!-- Bootstrap CSS -->
			<!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" integrity="sha384-WskhaSGFgHYWDcbwN70/dfYBj47jz9qbsMId/iRN3ewGhXQFZCSftd1LZCfmhktB" crossorigin="anonymous"> -->
			<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
			<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.2/jquery.min.js"></script>
			<link rel="stylesheet" href="css/all.css">
			<link rel="stylesheet" href="css/simple-sidebar.css">
			<link rel="stylesheet" href="css/bootstrap.css">
			<link rel="stylesheet" href="css/style.css">
			<link rel="stylesheet" href="css/media.css">
			<title></title>
			<link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
			<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
			<script type="text/javascript">
				google.charts.load('current', {'packages':['corechart']});
				google.charts.setOnLoadCallback(drawChart);
				
				function drawChart() {
					
					var data = google.visualization.arrayToDataTable([
					['Role','Number'],
					<?php
						
						$con = connect();
						$query="SELECT count(*) as number,role FROM user where  NOT role='Admin'  GROUP BY role";
						$result=mysqli_query($con,$query);
						while($row=mysqli_fetch_array($result))
						{
							echo "['".$row["role"]."',".$row["number"]."],";
						}
					?>
					]);
					var options = {
						'title':'Pourcentage des utilisateurs inscrits et des avocats',
						'legend':'left',
						'is3D':true,
						
					};
					
					var chart = new google.visualization.PieChart(document.getElementById('total'));
					
					chart.draw(data, options);
				}
			</script>
			<script type="text/javascript">
				google.charts.load('current', {'packages':['corechart']});
				google.charts.setOnLoadCallback(drawChart);
				
				function drawChart() {
					
					var data = google.visualization.arrayToDataTable([
					['Speciality','Number'],
					<?php
						
						$con = connect();
						$query="SELECT count(speciality) as number,speciality FROM user,lawyer WHERE user.u_id=lawyer.lawyer_id GROUP BY speciality";
						$result=mysqli_query($con,$query);
						while($row=mysqli_fetch_array($result))
						{
							echo "['".$row["speciality"]."',".$row["number"]."],";
						}
					?>
					]);
					var options = {
						'title':'Pourcentage de spécialité des avocats inscrits',
						'legend':'left',
						'is3D':true,
						
					};
					
					var chart = new google.visualization.PieChart(document.getElementById('total2'));
					
					chart.draw(data, options);
				}
			</script>
			<script type="text/javascript">
				google.charts.load('current', {'packages':['corechart']});
				google.charts.setOnLoadCallback(drawChart);
				
				function drawChart() {
					
					var data = google.visualization.arrayToDataTable([
					['Degree','Number'],
					<?php
						
						$con = connect();
						$query="SELECT count(degree) as number,degree FROM user,lawyer WHERE user.u_id=lawyer.lawyer_id GROUP BY degree";
						$result=mysqli_query($con,$query);
						while($row=mysqli_fetch_array($result))
						{
							echo "['".$row["degree"]."',".$row["number"]."],";
						}
					?>
					]);
					var options = {
						'title':'Pourcentage du diplôme des avocats inscrits',
						'legend':'left',
						'is3D':true,
						
					};
					
					var chart = new google.visualization.PieChart(document.getElementById('total3'));
					
					chart.draw(data, options);
				}
			</script>
			<script type="text/javascript">
				google.charts.load('current', {'packages':['corechart']});
				google.charts.setOnLoadCallback(drawChart);
				
				function drawChart() {
					
					var data = google.visualization.arrayToDataTable([
					['Practise Length','Number'],
					<?php
						
						$con = connect();
						$query="SELECT count(practise_Length) as number,practise_Length FROM user,lawyer WHERE user.u_id=lawyer.lawyer_id GROUP BY practise_Length";
						$result=mysqli_query($con,$query);
						while($row=mysqli_fetch_array($result))
						{
							echo "['".$row["practise_Length"]."',".$row["number"]."],";
						}
					?>
					]);
					var options = {
						'title':'Pourcentage des avocats expérimentés ',
						'legend':'left',
						'is3D':true,
						
					};
					
					var chart = new google.visualization.PieChart(document.getElementById('total4'));
					
					chart.draw(data, options);
				}
			</script>
			<script type="text/javascript">
				google.charts.load('current', {'packages':['corechart']});
				google.charts.setOnLoadCallback(drawChart);
				
				function drawChart() {
					
					var data = google.visualization.arrayToDataTable([
					['Name','Number'],
					<?php
						
						$con = connect();
						$query="SELECT count(booking.lawyer_id) as number,user.first_name as name FROM booking,lawyer,user WHERE booking.lawyer_id=lawyer.lawyer_id and user.u_id=lawyer.lawyer_id GROUP BY booking.lawyer_id";
						$result=mysqli_query($con,$query);
						while($row=mysqli_fetch_array($result))
						{
							echo "['".$row["name"]."',".$row["number"]."],";
						}
					?>
					]);
					var options = {
						'title':'Pourcentage des avocats les plus expérimentés ',
						'legend':'left',
						'is3D':true,
						
					};
					
					var chart = new google.visualization.PieChart(document.getElementById('total5'));
					
					chart.draw(data, options);
				}
			</script>
			
		</head>
		<body>
			<header class="customnav bg-success">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<nav class="navbar navbar-expand-lg ">
								<a class="navbar-brand cus-a" href="">Lawyer Management System</a>
								
								
								<div class="collapse navbar-collapse" id="navbarSupportedContent">
									<ul class="navbar-nav ml-auto ">
										
										
										<li class="">
											<a class="nav-link cus-a" href="logout.php">Deconnexion</a>
										</li>
										
									</ul>
									
								</div>
							</nav>
						</div>
					</div>
				</div>
			</header>
			<body>
				
				<div class="d-flex" id="wrapper">
					
					<!-- Sidebar -->
					<div class="bg-light border-right" id="sidebar-wrapper">
						<div class="sidebar-heading">Admin Panel</div>
						<div class="list-group list-group-flush">
							<a href="admin_dashboard.php" class="list-group-item list-group-item-action bg-light">Dashboard</a><!--this page-->
							<a href="admin_lawyer.php" class="list-group-item list-group-item-action bg-light">Voir Avocats</a><!--admin_lawyer page-->
							<a href="admin_user.php" class="list-group-item list-group-item-action bg-light">Voir Utilisateurs</a><!--admin_user page-->
							<a href="calendar_admin.php" class="list-group-item list-group-item-action bg-light">Agenda</a>
							<a href="calendar_admin.php" class="list-group-item list-group-item-action bg-light">Notifications               </a><!--admin_user page-->
						</div>
					</div>
					<!-- /#sidebar-wrapper -->
					
					<section class="bookingrqst">
						<div class="containerr">
							<div class="span7">   
								<div class="widget stacked widget-table action-table">
									
									<div class="widget-header">
										<?php if(isset($_GET['done'])){
											echo "<div class='alert alert-success alert-dismissible fade show'>
											<button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
											<strong>Bienvenu!</strong> Vous etes connecte(é) comme étant un(e) Admin.
											</div>";
										}?>
									</div> <!-- /widget-header -->
									
									<div class="widget-content ">
										<div class="row">
											<div class="col-md-6">
												<div id="total" ></div>
											</div>
											<div class="col-md-6">
												<div id="total2" ></div>
											</div>
											<div class="col-md-6">
												<div id="total3" ></div>
											</div>
											<div class="col-md-6">
												<div id="total4" ></div>
											</div>
											<div class="col-md-6">
												<div id="total5" ></div>
											</div>
										</div>
										
									</div> <!-- /widget -->
								</div>
							</div>
							
						    <div style="text-align: center;">
<!-- <div class="">
							<?php 
						
									require('date.php');
									$date = new Date();
									$year = date('y');
									$dates = $date->getAll($year);

                             
								?>
								<div class="periods" style="margin-top: 20px;">
								    <div class="year" style="font-size: 30px; color: #333; margin-bottom: 20px;">20<?php echo $year; ?>
									    <div class="months">
										   <ul style="list-style: none; padding: 0;">
										      <?php foreach($date->months as $id=>$mois): ?>
											  <li style="display: inline-block; margin-right: 10px;">
											  <a href="" id="LinkMonth<?php echo $id+1; ?>" style="text-decoration: none; color: #666; font-weight: bold;"><?php echo utf8_encode(substr(utf8_decode($mois),0,3)) ; ?></a></li>
											  <?php  endforeach;  ?>
										   </ul>
										</div>
										<?php $dates = current($dates); ?>
										<?php foreach($dates as $mois=>$days): ?>
											<div class="month" id="month<?php echo $mois; ?>" style="margin-bottom: 30px;">
											      <table style="width: 100%; border-collapse: collapse;">
												      <thead>
													     <tr style="background-color: #f0f0f0;">
														         <?php foreach($date->days as $jour): ?>
																	<th style="border: 1px solid #000;padding: 10px; color: #333;"><?php echo substr($jour,0,3); ?></th>
																<?php endforeach; ?>	
														 </tr>
													  </thead>
													  <tbody>
													       <tr>
														      <?php $end = end($days);foreach($days as $jour=>$w): ?>
																<?php if ($jour == 1 ): ?>
																    <td colspan="<?php echo $w-1; ?>" class="padding" style="border: 1px solid #000;background-color: #fff; height: 80px; width:80px;"></td>
																<?php endif; ?>
																<td style="border: 1px solid #000;" >
																    <div class="relative">
																		<div class="day">
																			 <?php echo $jour; ?>

																		</div>
																	</div >

																        
															    </td>
																<?php if ($w == 7): ?>	

														       
														   </tr>
														   <tr>
														        <?php endif; ?>

																<?php endforeach; ?>
																<?php if($end !=7): ?>
																	<td colspan="<?php echo 7-$end; ?>" class="padding" style="border: 1px solid #000;"></td>	
														        <?php endif; ?>
														   </tr>
													  </tbody>
												  </table>
											</div>
											
                                            <?php endforeach; ?>
								    </div>  -->
                                    <?php
									require 'Month.php';
									$month = new Month( $_GET['month']?? null, $_GET['year']?? null );
									?>
									<h1><?= $month->toString(); ?></h1>

									
									<table class="calendar__table" style="width: 100%; height: calc(100vh-128px);">
										<?php for($i = 0; $i < $month->getWeeks(); $i++): ?>
										<tr>
											<td style="padding: 10px; border: 1px solid #ccc; vertical-align: top; width: 14.20%;">Lundi</td>
											<td style="padding: 10px; border: 1px solid #ccc; vertical-align: top; width: 14.20%;">Maedi</td>
											<td style="padding: 10px; border: 1px solid #ccc; vertical-align: top; width: 14.20%;">Mercredi</td>
											<td style="padding: 10px; border: 1px solid #ccc; vertical-align: top; width: 14.20%;">Jeudi</td>
											<td style="padding: 10px; border: 1px solid #ccc; vertical-align: top; width: 14.20%;">Vendredi</td>
											<td style="padding: 10px; border: 1px solid #ccc; vertical-align: top; width: 14.20%;">Samedi</td>
											<td style="padding: 10px; border: 1px solid #ccc; vertical-align: top; width: 14.20%;">Dimanche</td>
										</tr>
										<?php endfor; ?>
									</table>
									


									
								</div>
								


			        </div>	
					
					</div>							
						</section>
						
						
					</div>
					<!-- /#wrapper -->
				
					
					
					
					
					
					
				</div>
				<!-- /#wrapper -->






				
				
				
				
			</body>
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
			
			
			
		</body>
		<script type="text/javascript">
			jQuery(function($){
                 $('.month').hide();
				 $('.month:first').show();
				 $('months a:first').addClass('active');
				 var current = 1;
				 $('.months a').click(function(){
					var month = $(this).attr('id').replace('LinkMonth','');
					if(month != current){
					    $('#month'+current).slideUp();
						$('#month'+month).slideDown();
						$('months a').removeClass('active');
						$('months a#LinkMonth'+month).addClass('active');
						current = month;



					}
					return false;
				 });
			});

		</script>
	</html>
	<?php
	}else 
	header('location:login.php?deactivate');
	
?>					