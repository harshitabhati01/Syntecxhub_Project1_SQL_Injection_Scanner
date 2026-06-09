<?php

$conn = mysqli_connect("localhost", "root", "", "vulnerable_db");

$message = "";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";

    echo $query . "<br>";
    
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0)
    {
        $message = "Login Successful";
    }
    else
    {
        $message = "Invalid Credentials";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Login Page</title>
</head>
<body>

<h2>SQL Injection Test Login</h2>

<form method="POST">

Username:
<input type="text" name="username">
<br><br>

Password:
<input type="text" name="password">
<br><br>

<input type="submit" name="login" value="Login">

</form>

<h3><?php echo $message; ?></h3>

</body>
</html>