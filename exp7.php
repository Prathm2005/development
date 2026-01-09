<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Clock</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .clock {
            background-color: #333;
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-size: 3em;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="clock" id="clock">
        <?php
            date_default_timezone_set('Your/Timezone'); 
            echo date('H:i:s');
        ?>
    </div>
    <script>
        function updateClock() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', '?time', true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    document.getElementById('clock').innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
        setInterval(updateClock, 1000);
    </script>
</body>
</html>

<?php
if (isset($_GET['time'])) {
    date_default_timezone_set('Your/Timezone'); // Set your timezone
    echo date('H:i:s');
    exit;
}
?>
