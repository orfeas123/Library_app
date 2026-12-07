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
    <link rel="stylesheet" href="css/Style.css" />
  </head>
<body>
  <header>
      <h1>Library</h1>
    </header>
   <div class="topnav">
          <form  method="GET">
          <a><label >Username:</label></a>
          <input type="text"  name="username" >
          <a><label >Password:</label></a>
          <input type="password"  name="password" >
        
          <input type="submit" value="Submit">
        </form> 

                    
    </div>    
  <h2>Login form</h2>
       
</body>
</html>

<?php
