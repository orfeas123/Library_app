<?php 
    
session_start();
if(isset($_SESSION['user']))
{
	 header('Location: account.php');
}
?>




<!DOCTYPE html>
<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Style.css" />
  </head>
<body>
  <header>
      <h1>Library</h1>
    </header>
   <div class="topnav">
    
          <a href="login.php">Log In</a>
          <a href="register.php">Sign Up</a>
        
        

                    
    </div>    
  <h2>Login form</h2>
       
</body>
</html>

