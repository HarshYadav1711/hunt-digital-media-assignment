<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Calendar</title>

    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        #calendar {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 15px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>Activity Calendar</h2>

<div id="calendar"></div>

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let calendarEl = document.getElementById('calendar');

        let calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 600,
            events: [
                {
                    title: 'Login Activity',
                    start: new Date().toISOString().split('T')[0]
                },
                {
                    title: 'Automation Test Run',
                    start: new Date(Date.now() + 86400000).toISOString().split('T')[0]
                }
            ]
        });

        calendar.render();
    });
</script>

</body>
</html>
