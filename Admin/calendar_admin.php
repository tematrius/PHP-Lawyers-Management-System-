<?php
session_start();
if ($_SESSION['login'] == TRUE AND $_SESSION['status'] == 'Active') {
    include("db_con/dbCon.php");
    $conn = connect();

    // Vérifier si un `unblock_id` est passé et mettre à jour le statut du rendez-vous
    if (isset($_GET['unblock_id'])) {
        $id = $_GET['unblock_id'];
        $sql = "UPDATE `booking` SET `status`='Acceptée' WHERE booking_id='$id'";
        $conn->query($sql);
        header("Location:lawyer_booking.php");
        exit();
    }

    // Vérifier si un `user_id` est passé et rediriger vers la page de recherche utilisateur
    if (isset($_GET['user_id'])) {
        $id1 = $_GET['user_id'];
        header("Location:user_find.php");
        exit();
    }

    require '../Month.php';
    $month = new Month($_GET['month'] ?? null, $_GET['year'] ?? null);
    $start = $month->getStartingDay()->modify('last monday');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Admin - Demandes de Rendez-vous & Calendrier</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <style>
        .calendar__table {
            width: 100%;
            height: calc(100vh - 300px);
        }
        .calendar__table td {
            height: 20%;
            border: 1px solid #ccc;
            padding: 10px;
            vertical-align: top;
            width: 14.20%;
        }
        .calendar__weekday {
            font-weight: bold;
            color: #000;
            font-size: 1.2em;
        }
        .calendar__day {
            font-size: 1.3em;
        }
        .calendar__othermonth .calendar__day {
            opacity: 0.3;
        }
    </style>
</head>

<body>
<div class="container-fluid position-relative d-flex p-0">
    <!-- Sidebar Start -->
    <div class="sidebar pe-4 pb-3">
        <nav class="navbar bg-secondary navbar-dark">
            <a href="#" class="navbar-brand mx-4 mb-3">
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
                <a href="Admin_utilisateur.php" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>Clients</a>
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
                        <a href="logout.php" class="dropdown-item">Deconnexion</a>
                    </div>
                </div>
            </div>
        </nav>
        <!-- Navbar End -->
        <!-- Calendrier Start -->
        <div class="container-fluid pt-4 px-4">
            <div class="bg-secondary text-center rounded p-4">
                <div class="d-flex flex-row align-items-center justify-content-between mx-sm-3">
                    <h1><?= $month->toString(); ?></h1>
                    <div>
                        <a href="calendar_admin.php?month=<?= $month->previewMonth()->month; ?>&year=<?= $month->previewMonth()->year; ?>" class="btn btn-primary">&lt;</a>
                        <a href="calendar_admin.php?month=<?= $month->nextMonth()->month; ?>&year=<?= $month->nextMonth()->year; ?>" class="btn btn-primary">&gt;</a>
                    </div>
                </div>

                <table class="calendar__table">
                    <?php for ($i = 0; $i < $month->getWeeks(); $i++): ?>
                        <tr>
                            <?php foreach ($month->days as $k => $day):
                                $date = (clone $start)->modify("+" . ($k + $i * 7) . " days"); ?>
                                <td class="<?= $month->withinMonth($date) ? '' : 'calendar__othermonth'; ?>" data-date="<?= $date->format('Y-m-d'); ?>">
                                    <?php if ($i === 0): ?>
                                        <div class="calendar__weekday"><?= $day; ?></div>
                                    <?php endif; ?>
                                    <div class="calendar__day"><?= $date->format('d'); ?></div>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endfor; ?>
                </table>
            </div>
        </div>
        <!-- Calendrier End -->
         <!-- Calendrier End -->
<div id="rendezvous-list" class="container-fluid pt-4 px-4">
    <h4>Rendez-vous Confirmés :</h4>
</div>


									
	







				
				
				
				
			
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
    <script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.calendar__table td').forEach(cell => {
        cell.addEventListener('click', function() {
            const date = this.dataset.date;
            if (date) {
                fetchRendezvous(date);
            }
        });
    });
});

function fetchRendezvous(date) {
    fetch('get_rendezvous.php?date=' + encodeURIComponent(date))
        .then(response => response.json())
        .then(data => {
            displayRendezvous(data);
        })
        .catch(error => console.error('Error fetching rendezvous:', error));
}

function displayRendezvous(data) {
    const rendezvousList = document.getElementById('rendezvous-list');
    rendezvousList.innerHTML = `
        <h4>Rendez-vous Confirmés :</h4>
        <div class="bg-secondary rounded h-100 p-4">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Lawyer</th>
                        <th scope="col">Client</th>
                        <th scope="col">Start Time</th>
                        <th scope="col">End Time</th>
                        <th scope="col">Description</th>
                        <th scope="col">Date</th>
                    </tr>
                </thead>
                <tbody>
                    ${data.length === 0 ? '<tr><td colspan="7">Aucun rendez-vous pour cette date.</td></tr>' : data.map((rdv, index) => `
                        <tr>
                            <th scope="row">${index + 1}</th>
                            <td>${rdv.lawyer_id} </td>
                            <td>${rdv.client_id} </td>
                            <td>${rdv.heure_debut}</td>
                            <td>${rdv.heure_fin}</td>
                            <td>${rdv.description}</td>
                            <td>${rdv.date}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;
}


</script>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

<?php
	}else
	header('location:../login.php?deactivate');
?>	
