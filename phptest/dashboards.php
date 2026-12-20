<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: log.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home Page</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
        }

        .carousel {
            width: 85%;
            margin: 40px auto;
            border-radius: 12px;
            overflow: hidden;
        }

        .carousel img {
            height: 420px;
            object-fit: cover;
            width: 100%;
            
        }
       

        .welcome {
    text-align: center;
  margin-top: 35px;
        }
    </style>

</head>

<body>

    

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">


            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="home.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="reg.php">Register</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="addevent.php">Add Event</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-warning" href="logout.php">Logout</a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>
    
    <div class="container welcome">
        
        <h4>
            Hello,
            <?php echo htmlspecialchars($_SESSION['email']); ?>!
        </h4>

    </div>


    

    <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">

        

        <div class="carousel-indicators">

            <button type="button" data-bs-target="#myCarousel"
                data-bs-slide-to="0" class="active"></button>

            <button type="button" data-bs-target="#myCarousel"
                data-bs-slide-to="1"></button>

            <button type="button" data-bs-target="#myCarousel"
                data-bs-slide-to="2"></button>

        </div>

        <div class="carousel-inner">

            <div class="carousel-item active">

                <img src="images.jpg"
     class="d-block w-100"
     alt="First Image">

            </div>

            <div class="carousel-item">

               <img src="images (1).jpg" class="d-block w-100"> 

            </div>

            <div class="carousel-item">

               <img src="" class="d-block w-100">

            </div>

        </div>

        <button class="carousel-control-prev" type="button"
            data-bs-target="#myCarousel" data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </button>
        

        <button class="carousel-control-next" type="button"
            data-bs-target="#myCarousel" data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

        </button>

        


>
                </div>

            </div>

        </div>

    </div>

</div>


    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>