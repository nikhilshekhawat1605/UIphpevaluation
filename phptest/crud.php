<?php
session_start();
include "dbconn.php";

if (!isset($_SESSION['email'])) {
    header("Location: log.php");
    exit();
}


if (isset($_POST['delete'])) {

    $id = (int) $_POST['id'];

    $sql = $conn->prepare("delete from cruds WHERE id = ?");
    $sql->bind_param("i", $id);

    if ($sql->execute()) {
        header("Location: dashboards.php?deleted=1");
        exit();
    }

    $sql->close();
}



if (isset($_POST['update'])) {

    $id = (int) $_POST['id'];

    $station= ($_POST['stationname']);
    $stationlocation = $_POST['stationlocation'];
    $city = $_POST['city'];
    $connector = trim($_POST['connectortype']);
    $chargingpower = trim($_POST['chargingpower']);
    $stationstatus = $_POST['stationstatus'];

    $sql = $conn->prepare(
        "UPDATE cruds SET stationame = ?,  stationlocation = ?, city = ?, connector = ?,chargingpower = ?, stationstatus = ? WHERE id = ?"
    );

    $sql->bind_param(
        "ssssssi", $station,$stationlocation, $city,$connector,$chargingpower  , $id
    );

    if ($sql->execute()) {
        header("Location: dashboard.php?updated=1");
        exit();
    
    $sql->close();
}



$editRow = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $sql = $conn->prepare("SELECT * FROM cruds WHERE id = ?");
    $sql->bind_param("i", $id);
    $sql->execute();

    $result = $sql->get_result();
    $editRow = $result->fetch_assoc();

    $sql->close();
}



$result = $conn->query("select * from cruds order by id DESC");

if (!$result) {
    die("Fetch Error: " . $conn->error);
}



function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">




<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="home.php"></a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="home.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="addevent.php">Add Event</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>

        </div>

    </div>

</nav>





                    <button type="submit"
                            name="update"
                            class="btn btn-success">

                        Update Event

                    </button>


                    <a href="dashboard.php" class="btn btn-secondary">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    <?php } ?>


    

    <div class="mb-3 text-end">

        <a href="addevent.php" class="btn btn-primary">

            

        </a>

    </div>

    <div class="card">

        <div class="card-header bg-dark text-white">

            <h4 class="mb-0"></h4>

        </div>


        <div class="card-body">

            <p>
                Total Events:
                <strong><?php echo $result->num_rows; ?></strong>
            </p>


            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th>Station Name</th>
                            <th>Station locatio</th>
                            <th>City</th>
                            <th>Connector</th>
                            <th>Charging</th>
                            <th>stationstatus</th>
                            <th>Techinal</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if ($result->num_rows > 0) { ?>

                            <?php while ($row = $result->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        <?php echo clean($row['id']); ?>
                                    </td>

                                    <td>
                                        <?php echo clean($row['stationmame']); ?>
                                    </td>

                                    <td>
                                        <?php echo clean($row['stationlocation']); ?>
                                    </td>

                                    <td>
                                        <?php echo clean($row['city']); ?>
                                    </td>

                                    <td>
                                        <?php echo clean($row['connectortype']); ?>
                                    </td>

                                    <td>
                                        <?php echo clean($row['chargingpower']); ?>
                                    </td>

                                    <td>

                                        

                                        <a href="dashboard.php?edit=<?php echo (int)$row['id']; ?>"
                                           class="btn btn-warning btn-sm">

                                            Update

                                        </a>


                                        

                                        <form method="POST"
                                              action="dashboard.php"
                                              style="display:inline;">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?php echo (int)$row['id']; ?>">

                                            <button type="submit"
                                                    name="delete"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this event?');">

                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="7" class="text-center">

                                    No events found.

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>