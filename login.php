<?php
    session_start();
    require_once('Config/db.php');
    if(isset($_SESSION['user_id']))
{
	 header('Location: dashboard.php');
     exit();


}
$error = '';

   
    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email_id = $_POST['email'] ;
        $password_id = $_POST['password'];  
        $sql = "SELECT user_id, username, password_hash, role_id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        if ($user && password_verify($password_id, $user['password_hash'])) {
            $_SESSION['user_id']  = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id']  = $user['role_id'];
            header('Location: dashboard.php');
            exit();
            } else {
                $error = "Invalid email or password.";
        }
    }





?>

<!DOCTYPE html>
    <head>
        <meta charset="utf-8">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/Style.css" />
    </head>
    <body>
        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form id = "SubmitInfo"  method="POST">
            <label >Password:</label><br>
            <input type="password"  name="password" requiredS ><br><br>
            <label>Email:</label><br>
            <input type="email" name="email" required><br><br>
            
            <input type="submit" value="Submit">
        </form> 
        
    </body>
</html>