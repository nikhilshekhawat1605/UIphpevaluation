<?php

include "dbconn.php";

if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $fullname = ($_POST['fullname']);
     $email = ($_POST['email']);
    $password = password_hash ($_POST['password'],PASSWORD_DEFAULT);
$phonenumber = ($_POST['phonenumber']);
$dateofbirth = ($_POST['dateofbirth']);
$address = ($_POST['address']);
$city = ($_POST['city']);
//$usertype = ($_POST['usertype']);
//$preferredvehicle = ($_POST['preferredvehicle']);


$sql = $conn->prepare ('insert into regt(fullname ,email , password , phonenumber,dateofbirth , address , city )values (?,?,?,?,?,?,?)');

$sql->bind_param("sssssss", $fullname , $email , $password , $phonenumber , $dateofbirth ,$address ,$city);

if ($sql ->execute()){
    header ("location:log.php");
}
}
?>



<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

<style>
    
        body{
           font-family: Arial, sans-serif;
            background: linear-gradient(-45deg, #4c5688);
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
        <header>
            <!-- place navbar here -->
        </header>
        <main>
<div class="container">

    <h2>Registration Form</h2>

    <form action="" method="POST">

        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Enter full name" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
       
        <label>Phone Number</label>
        <input type="text" name="phonenumber" placeholder="Enter phone number" required>

       <label>Date of birth</label>
        <input type="date" name="dateofbirth" placeholder="Enter Date Of Birth" required>

        <label>Address</label>
        <input type="text" name="address" placeholder="Enter address" required>

        <label>City</label>
        <input type="text" name="city" placeholder="Enter city" required>

        <label>User Type </label>
         <select name="category" class="form-select" required>

                            <option value="individual"
                                >
                                Individual
                            </option>

                            <option value="bussiness"
                                >
                                Busines
                            </option>

                        </select>
<br>
                         <label>Preferred Vehicle </label>
         <select name="category" class="form-select" required>

                            <option value="twowheeler"
                                >
                                Two Vehicle
                            </option>

                            <option value="fourwheeler"
                                >
                                Four wheeler
                            </option>

                              <option value="commercial"
                                >
                            Commercial
                            </option>

                        </select>
<br>

        <button type="submit">Register</button>

    </form>

        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>

