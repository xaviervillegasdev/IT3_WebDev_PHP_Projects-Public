
<script>
    function initializeSystem() {
        alert("Welcome to the team XAVIER A. VILLEGAS");
        
        console.log("System initialized for Xavier.");
    }
</script>
<?php

date_default_timezone_set('Asia/Manila');

$serverDate = date("l, F j, Y");
$serverTime = date("g:i A");
$phpVersion = phpversion();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #001: Junior Dev Onboarding</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            width: 450px;
        }
        h1 {
            color: #2e7d32;
            margin-top: 0;
            font-size: 28px;
        }
        .name-label {
            color: #2e7d32;
            font-weight: bold;
        }
        .quote {
            font-style: italic;
            color: #555;
            margin: 15px 0;
        }
        .tech-stack-title {
            color: #2e7d32;
            font-weight: bold;
            margin-top: 20px;
        }
        ul {
            padding-left: 20px;
            color: #333;
        }
        li {
            margin-bottom: 5px;
        }
        .btn-init {
            background-color: #008cba;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin: 20px 0;
            width: 100%;
        }
        .btn-init:hover {
            background-color: #0077a0;
        }
        .server-info {
            margin-top: 25px;
            padding-left: 15px;
            border-left: 4px solid #00a884; /* Vertical green line from screenshot */
            font-size: 0.9rem;
            color: #444;
        }
        .server-info h4 {
            margin: 0 0 10px 0;
            color: #2e7d32;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Junior Software Engineer</h1>
    
    <p><span class="name-label">Name:</span> XAVIER A. VILLEGAS</p>
    
    <p class="quote">"Ready to learn PHP and MySQL this semester!"</p>

    <div class="tech-stack">
        <div class="tech-stack-title">Current Tech Stack:</div>
        <ul>
            <li>HTML5 & CSS3</li>
            <li>JavaScript (Basics)</li>
            <li>XAMPP Environment</li>
        </ul>
    </div>

    <button class="btn-init" onclick="initializeSystem()">Initialize System</button>

    <div class="server-info">
        <h4>Server Information</h4>
        <p><strong>Server Date:</strong> <?php echo $serverDate; ?></p>
        <p><strong>Server Time:</strong> <?php echo $serverTime; ?></p>
        <p><strong>PHP Version:</strong> <?php echo $phpVersion; ?></p>
    </div>
</div>

<script>
    function initializeSystem() {
        alert("Welcome to the team XAVIER A. VILLEGAS");
    }
</script>

</body>
</html>