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
        $user_id = $_POST['username'];
        $email_id = $_POST['email'] ;
        $password_id = $_POST['password']; 
        $role_id = $_POST['role_id'];
        $code = $_POST['registration_code'];
     
        if (($role_id == 1 && $code === "MEMB2026") || ($role_id == 2 && $code === "LIBR2026")){
            $sql = "INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)";
            $hashed_password = password_hash($password_id, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssi", $user_id, $email_id, $hashed_password, $role_id);
            try{
                if (mysqli_stmt_execute($stmt)) {
                    header('Location: login.php');
                    exit();
                    } else {
                        $error = "Registration failed: " . mysqli_error($conn);
                    }
            }catch (mysqli_sql_exception $e){
                if ($e->getCode() == 1062) {
                $error = "That username or email is already registered.";
                } else {
                    $error = "Registration failed: " . $e->getMessage();
                }

            }
                
        }else{
            $error = "Invalid registration code for the selected role.";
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
            <label >Username:</label><br>
            <input type="text"  name="username" ><br>
            <label >Password:</label><br>
            <input type="password"  name="password" ><br><br>
            <label>Email:</label><br>
            <input type="email" name="email" required><br><br>
            <select name="role_id">
                <option value="1">Member</option>
                <option value="2">Librarian</option>
            </select>
            <input type="text" name="registration_code" required><br><br>
            
            <input type="submit" value="Submit">
        </form> 
        <script>
            document.getElementById('SubmitInfo').addEventListener('submit', function(event) {
            const username = document.querySelector('input[name="username"]').value.trim();
            const email    = document.querySelector('input[name="email"]').value.trim();
            const password = document.querySelector('input[name="password"]').value;
            const code     = document.querySelector('input[name="registration_code"]').value.trim();

            if (username === '' || email === '' || password === '' || code === '') {
                alert('All fields are required.');
                event.preventDefault(); // Stops the form from submitting
                return;
            }

            if (password.length < 6) {
                alert('Password must be at least 6 characters long.');
                event.preventDefault(); // Stops the form from submitting
                return;
            }
            });
        </script>


    </body>



</html>











