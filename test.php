<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calendrier des Rendez-vous</title>
  <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core/main.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core/main.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid/main.min.js"></script>
  <link rel="stylesheet" href="">
  <style>
    body {
  font-family: Arial, sans-serif;
  background-color: #f4f4f4;
  margin: 0;
  padding: 0;
}

.calendar {
  max-width: 800px;
  margin: 20px auto;
  background-color: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h2 {
  text-align: center;
}

#calendar {
  width: 100%;
}
  </style>
</head>
<body>
  <div class="calendar">
    <h2>Calendrier des Rendez-vous</h2>
    <div id="calendar"></div>
  </div>
  <script>
                                      document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    events: [
      {
        title: 'Rendez-vous 1',
        start: '2024-03-15',
        description: 'Description du rendez-vous 1'
      },
      {
        title: 'Rendez-vous 2',
        start: '2024-03-20',
        description: 'Description du rendez-vous 2'
      }
      // Ajoutez plus d'événements ici
    ],
    eventClick: function(info) {
      alert('Client: ' + info.event.title + '\nAvocat: ' + info.event.extendedProps.avocat + '\nDescription: ' + info.event.extendedProps.description);
    }
  });

  calendar.render();
});
  </script>
</body>
</html>
