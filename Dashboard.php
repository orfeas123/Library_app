<?php

 session_start();
  if(!isset($_SESSION['user_id']))
{
	 header('Location: login.php');
     exit();
}
$error = '';

  


?>

<!DOCTYPE html>
  <head>
     <meta charset="utf-8">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/Style.css" />
  </head>
  <body><h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <div class="topnav">
    <?php if ($_SESSION['role_id'] == 1): ?>
        <a href="Members/browse_books.php">Books</a>
        <a href="Members/reservation.php">Reserve</a>
    <?php elseif ($_SESSION['role_id'] == 2): ?>
        <a href="Library/manage_books.php">Manage Books</a>
        <a href="Library/loans.php">Manage Loans</a>
    <?php endif; ?>
    <a href="logout.php">Log out</a>
</div>  
 
  </body>



</html>