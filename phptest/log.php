
<?php
include "dbconn.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = ($_POST['email']);
    $password = $_POST['password'];

    $sql = $conn->prepare("select password from regt WHERE email = ?");

    $sql->bind_param("s", $email);
    $sql->execute();

    $sql->bind_result($hashedpassword);

    if ($sql->fetch()) {

        if (password_verify($password, $hashedpassword)) {

            $_SESSION['email'] = $email;

            header("Location: home.php");
            exit();

        } 
    }
    $sql->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <style>
body{
           font-family: Arial, sans-serif;
            background: linear-gradient(-45deg, #647dbb);
            background-size: 400% 400%;
            animation: gradient 8s ease infinite;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
           .container {
            background: white;
            width: 350px;
            padding: 25px;
            border-radius: 10px;
        }

          h2 {
            text-align: center;
        }

          input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

          button {
            width: 100%;
            padding: 10px;
            background: #344ba7;
            color: white;
            border: none;
        
        }


    </style>

</head>

<body>

<div class="container">

    <h2>Login Form</h2>

    <form action="" method="POST">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit">Login</button>

    </form>

   

</div>

</body>
</html>