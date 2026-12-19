<?php

session_start();

// 1. Not logged in? Send to login page
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// 2. Wrong role? Block and display "Forbidden Action"
if ($_SESSION['role_id'] != 1) {
    http_response_code(403);
    die("<h1>Forbidden Action</h1><p>You do not have permission to access this page.</p><a href='../dashboard.php'>Back to Dashboard</a>");
}






?>


<!DOCTYPE html>
    <head>
        <meta charset="utf-8">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/Style.css" />
    </head>
    <body>
        Hiii this is broswe books page
    </body>
</html>