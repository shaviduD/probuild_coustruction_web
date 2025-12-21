<?php

session_start(); // Always start the session first

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    // Redirect to login page if not logged in
    header("Location: ../../web/log/log.php");
    exit();
}


$servername = "localhost";
$dbuser     = "root";
$dbpass     = "";
$database   = "probuild";

// Create connection
$conn = mysqli_connect($servername, $dbuser, $dbpass, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['del_user'])) {

            $username = $_POST['iduser'];


            // Prepare statement to fetch hashed password
            $stmt = $conn->prepare("DELETE FROM signin WHERE Username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $erroruser2 = "delete sussesfully";
                header("Location: appoinments.php?erroruser2=" . urlencode($erroruser2));
            } else {
                $erroruser = "Invalid username";
                header("Location: appoinments.php?erroruser=" . urlencode($erroruser));
                exit();
            }
        } elseif (isset($_POST['psearch'])) {
            $pid = $_POST['pid'];

            $stmt = $conn->prepare("SELECT appointmentID, fname, email, mobile, projectdate, location, projectdis 
                            FROM appointments WHERE appointmentID = ?");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }

            // Bind the parameter
            $stmt->bind_param("i", $pid);

            if ($stmt->execute()) {
                $stmt->bind_result($id, $name, $email, $mobile, $date, $location, $dis);

                $appointments = [];

                while ($stmt->fetch()) {
                    $appointments[] = [
                        'id'       => $id,
                        'name'     => $name,
                        'email'    => $email,
                        'mobile'   => $mobile,
                        'date'     => $date,
                        'location' => $location,
                        'dis'      => $dis
                    ];
                }

                // Convert array to JSON string before passing in URL
                $appointments_json = urlencode(json_encode($appointments));

                header("Location: appoinments.php?appointments=" . $appointments_json . "#moda");
                exit;

                $stmt->close();
            }
        } elseif (isset($_POST['reject'])) {

            $aid = $_POST['aid'];
            $mint = $_POST['apoim'];
            // Prepare statement to fetch hashed password
            $stmt = $conn->prepare("UPDATE appointments SET appointmentmint = ? ,status = 'Rejected'  WHERE appointmentID = ?");
            $stmt->bind_param("ss", $mint, $aid);
            $stmt->execute();
        } elseif (isset($_POST['accept'])) {




            $aid = $_POST['aid'];
            $mint = $_POST['apoim'];
            // Prepare statement to fetch hashed password
            $stmt = $conn->prepare("UPDATE appointments SET appointmentmint = ? ,status = 'Accepted'  WHERE appointmentID = ?");
            $stmt->bind_param("ss", $mint, $aid);
            $stmt->execute();
        }
    }
}

?>

<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Dashboard - Brand</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css?h=b77f9cffb8754f588d38677bb31f69bb">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome5-overrides.min.css?h=d10b6c02b76e3f05c44d290530be1366">
    <link rel="stylesheet" href="assets/css/styles.min.css?h=e1f09809726ae8fa12aab2b9093f07c1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
</head>

<body id="page-top">
    <div data-aos="fade-up" id="wrapper">
        <nav class="navbar align-items-start p-0 sidebar sidebar-dark accordion bg-gradient-primary navbar-dark"
            style="background: rgb(1,23,85);border-top-right-radius: 10px;">
            <div class="container-fluid d-flex flex-column p-0"><a
                    class="navbar-brand d-flex justify-content-center align-items-center m-0 sidebar-brand" href="#">
                    <div class="mx-3 sidebar-brand-text"><img class="img-fluid" width="3695" height="960"
                            src="assets/img/logowhiteblue.png?h=684d85a7fbf21842232dae4cba4db042"></div>
                </a>
                <hr class="my-0 sidebar-divider" style="color: rgb(249,250,255);background: #ffffff;width: 80%;">
                <ul class="navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i
                                class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                    <li class="nav-item"><a class="nav-link active" href="appoinments.php"><i
                                class="fas fa-user"></i><span>Customers &amp; appontments</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="portfolio.php"><i
                                class="fas fa-table"></i><span>Portfolio</span></a></li>
                    <li>
                        <a href="../../web/log/log.php"><button class="btn">
                                log out
                            </button></a>
                    </li>
                </ul>
                <div class="text-center d-none d-md-inline"><button class="btn rounded-circle border-0"
                        id="sidebarToggle" type="button"></button></div>
            </div>
        </nav>
        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-expand bg-white shadow mb-4 topbar">
                    <div class="container-fluid">
                        <h1 class="pulse animated" style="font-weight: bold;color:green;">HELLO ADMIN<i
                                class="fas fa-user-circle"></i></h1>
                    </div>
                </nav>
                <div class="container-fluid">
                    <div style="background: #f7f7f7;padding: 5px;border-radius: 20px;box-shadow: 0px 1px 4px;">
                        <div class="d-sm-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
                            <h3 class="text-dark mb-0" style="font-weight: bold;">Customers</h3><a
                                class="btn btn-sm d-none d-sm-inline-block" role="button" data-bss-hover-animate="pulse"
                                href="#" style="color: rgb(255,255,255);background: #00255c;border-radius: 11px;"><i
                                    class="fas fa-download fa-sm text-white-50"></i>&nbsp;Generate Report</a>
                        </div>
                        <div class="row" data-aos="fade-up">
                            <div class="col-md-6 col-xl-3 mb-4">
                                <div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
                                    <div class="card-body">
                                        <div class="row g-0 align-items-center">
                                            <div class="col me-2">
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs">
                                                    <span>Total Users</span>
                                                </div>
                                                <div class="text-dark mb-0 fw-bold h5"><span><?php
                                                                                                // Query to count feedbacks
                                                                                                $sqlfeed = "SELECT COUNT(*) AS total FROM signin";
                                                                                                $resultfeed = $conn->query($sqlfeed);

                                                                                                if ($resultfeed) {
                                                                                                    $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                                                                                                    echo $row['total'];                  // print the count value
                                                                                                } else {
                                                                                                    echo "Query failed: " . $conn->error;
                                                                                                }
                                                                                                ?></span></div>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-user-friends"
                                                    style="color: rgb(0,15,109);font-size: 45px;"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <hr style="color: rgb(0,0,0);"><!-- Start: Split Button Success --><a
                                    class="btn btn-success btn-icon-split" role="button" data-bss-hover-animate="pulse"
                                    style="display: block;background: rgb(28,128,200);border-radius: 9px;"
                                    data-bs-target="#modal-2" data-bs-toggle="modal"><span class="text-white-50 icon"
                                        style="background: rgba(0,0,0,0);"><i class="fas fa-braille"></i></span><span
                                        class="text-white text">Show All</span></a><!-- End: Split Button Success -->
                                <hr style="color: rgb(0,0,0);">
                            </div>
                        </div><!-- Start: Chart -->
                        <div class="row" data-aos="fade-up">
                            <div class="col-lg-7 col-xl-8">
                                <div class="card shadow mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="text-primary m-0 fw-bold">User's Projects</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="card shadow mb-4">
                                            <div class="card-header py-3"><!-- Start: Navbar White -->
                                                <nav class="navbar navbar-expand bg-white shadow mb-4 topbar">
                                                    <div class="container-fluid">
                                                        <form
                                                            class="d-none d-sm-inline-block mw-100 ms-md-3 me-auto my-2 my-md-0 navbar-search">
                                                            <div class="input-group"><input
                                                                    class="bg-light form-control border-0 small"
                                                                    type="text" placeholder="user id..."><button
                                                                    class="btn btn-primary py-0" type="button"><i
                                                                        class="fas fa-search"></i></button></div>
                                                        </form>
                                                    </div>
                                                </nav><!-- End: Navbar White -->
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>User name</th>
                                                                <th>Project id</th>
                                                                <th>Project name</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>admin</td>
                                                                <td>admin</td>
                                                                <td>admin</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card shadow mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="text-primary m-0 fw-bold">Delete User</h6>
                                    </div>
                                    <form action="" method="post"
                                        class="d-none d-sm-inline-block mw-100 ms-md-3 me-auto my-2 my-md-0 navbar-search">
                                        <div class="input-group"><input class="bg-light form-control border-0 small"
                                                type="text" placeholder="username..." name="iduser"><button
                                                class="btn btn-primary py-0" type="submit" name="del_user"><i
                                                    class="fa fa-remove"></i></button>
                                            <?php
                                            if (isset($_GET['erroruser'])) {
                                                $u = $_GET['erroruser'];
                                                echo '<p style="color:red;">' . $u . '</p>';
                                            } elseif (isset($_GET['erroruser2'])) {
                                                $u = $_GET['erroruser2'];
                                                echo '<p style="color:green;">' . $u . '</p>';
                                            }

                                            ?>
                                        </div>
                                    </form>
                                </div><i class="fa fa-users pulse animated infinite"
                                    style="font-size: 150px;display: inline-flex;"></i>
                            </div>
                        </div><!-- End: Chart -->
                    </div>
                    <div
                        style="background: #f7f7f7;padding: 5px;border-radius: 20px;box-shadow: 0px 1px 4px;margin-top: 30px;">
                        <div class="d-sm-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
                            <h3 class="text-dark mb-0" style="font-weight: bold;">Appointments</h3><a
                                class="btn btn-sm d-none d-sm-inline-block" role="button" data-bss-hover-animate="pulse"
                                href="#" style="color: rgb(255,255,255);background: #00255c;border-radius: 11px;"><i
                                    class="fas fa-download fa-sm text-white-50"></i>&nbsp;Generate Report</a>
                        </div>
                        <div class="row" data-aos="fade-up">
                            <div class="col-md-6 col-xl-3 mb-4">
                                <div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
                                    <div class="card-body">
                                        <div class="row g-0 align-items-center">
                                            <div class="col me-2">
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs">
                                                    <span>Total appointments</span>
                                                </div>
                                                <div class="text-dark mb-0 fw-bold h5"><span><?php
                                                                                                // Query to count feedbacks
                                                                                                $sqlfeed = "SELECT COUNT(*) AS total FROM appointments";
                                                                                                $resultfeed = $conn->query($sqlfeed);

                                                                                                if ($resultfeed) {
                                                                                                    $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                                                                                                    echo $row['total'];                  // print the count value
                                                                                                } else {
                                                                                                    echo "Query failed: " . $conn->error;
                                                                                                }
                                                                                                ?></span></div>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-newspaper"
                                                    style="color: rgb(0,15,109);font-size: 45px;"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <hr style="color: rgb(0,0,0);"><!-- Start: Split Button Success --><a
                                    class="btn btn-success btn-icon-split" role="button" data-bss-hover-animate="pulse"
                                    style="display: block;background: rgb(28,128,200);border-radius: 9px;"
                                    data-bs-target="#modal-3" data-bs-toggle="modal"><span class="text-white-50 icon"
                                        style="background: rgba(0,0,0,0);"><i class="fas fa-braille"></i></span><span
                                        class="text-white text">Show All</span></a><!-- End: Split Button Success -->
                                <hr style="color: rgb(0,0,0);">
                            </div>
                        </div><!-- Start: Chart -->
                        <div class="row" data-aos="fade-up">
                            <div class="col-lg-7 col-xl-8">
                                <div class="card shadow mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="text-primary m-0 fw-bold">New Appointment</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="card shadow mb-4">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table" id="ta">
                                                        <thead>
                                                            <tr>
                                                                <th>Appointment Id</th>
                                                                <th>Customer name</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            // First query for table rows
                                                            $sql = "SELECT appointmentID, fname, status FROM appointments WHERE status = 'pending'";
                                                            $result = $conn->query($sql);

                                                            if ($result->num_rows > 0) {
                                                                while ($row = $result->fetch_assoc()) {
                                                                    $id = (int)$row['appointmentID'];
                                                            ?>
                                                                    <tr>
                                                                        <td>
                                                                            <?php echo htmlspecialchars($row['appointmentID']); ?><form action="" method="post">
                                                                                <input type="hidden" name="pid" value="<?php echo $id; ?>">

                                                                                <button class="btn btn-sm btn-info" name="psearch"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#modalap-<?php echo $id; ?>">
                                                                                    View
                                                                                </button>
                                                                            </form>
                                                                        </td>
                                                                        <td><?php echo htmlspecialchars($row['fname']); ?></td>
                                                                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                                                                    </tr>
                                                            <?php
                                                                }
                                                            } else {
                                                                echo "<tr><td colspan='3'>No data found</td></tr>";
                                                            }
                                                            ?>

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card shadow mb-4" >
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="text-primary m-0 fw-bold">Quick search with id</h6>
                                    </div>
                                    <div class="card-body">
                                        <form action="" method="post"
                                            class="d-none d-sm-inline-block mw-100 ms-md-3 me-auto my-2 my-md-0 navbar-search">
                                            <div class="input-group"><input class="bg-light form-control border-0 small"
                                                    type="text" placeholder="project id..." name="apid"><button
                                                    class="btn btn-primary py-0" type="submit" name="apser"><i class="fa fa-search"></i></button></div>
                                        </form>

                                         <table class="table">
                            <thead>
                                <tr>
                                    <th>appointment id</th>
                                    <th>customer name</th>
                                    <th>status</th>
                                    <th>location</th>
                                    <th>date</th>
                                    <th>mint</th>
                                </tr>
                            </thead>
                            <tbody>
                           <?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['apser'])) {
        $apid = $_POST['apid'];

        // Prepare statement
        $stmt = $conn->prepare("SELECT appointmentID, fname, status, location, projectdate, appointmentmint 
                                FROM appointments 
                                WHERE appointmentID = ?");
        $stmt->bind_param("i", $apid);

        // Execute
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['appointmentID']}</td>
                        <td>{$row['fname']}</td>
                        <td>{$row['status']}</td>
                        <td>{$row['location']}</td>
                        <td>{$row['projectdate']}</td>
                        <td>{$row['appointmentmint']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No data found</td></tr>";
        }

        $stmt->close();
    }
}
?>

                            </tbody>
                        </table>

                                    </div>

                                </div>
                            </div>
                            <div class="col" style="margin-left: auto;" id="load123">
                                <div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
                                    <div class="card-body">
                                        <div class="row g-0 align-items-center">
                                            <div class="col me-2">
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs">
                                                    <span>Total appointments</span>
                                                </div>
                                                <div class="text-dark mb-0 fw-bold h5"><span><?php
                                                                                                // Query to count feedbacks
                                                                                                $sqlfeed = "SELECT COUNT(*) AS total FROM appointments";
                                                                                                $resultfeed = $conn->query($sqlfeed);

                                                                                                if ($resultfeed) {
                                                                                                    $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                                                                                                    echo $row['total'];                  // print the count value
                                                                                                } else {
                                                                                                    echo "Query failed: " . $conn->error;
                                                                                                }
                                                                                                ?></span></div>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-newspaper"
                                                    style="color: rgb(0,15,109);font-size: 45px;"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
                                    <div class="card-body">
                                        <div class="row g-0 align-items-center">
                                            <div class="col me-2">
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs"><span>new
                                                        appointments</span></div>
                                                <div class="text-dark mb-0 fw-bold h5"><span><?php
                                                                                                // Query to count feedbacks
                                                                                                $sqlfeed = "SELECT COUNT(*) AS total FROM appointments WHERE status = 'pending'";
                                                                                                $resultfeed = $conn->query($sqlfeed);

                                                                                                if ($resultfeed) {
                                                                                                    $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                                                                                                    echo $row['total'];                  // print the count value
                                                                                                } else {
                                                                                                    echo "Query failed: " . $conn->error;
                                                                                                }
                                                                                                ?></span></div>
                                            </div>
                                            <div class="col-auto"><svg xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 512 512" width="1em" height="1em" fill="currentColor"
                                                    style="color: rgb(0,15,109);font-size: 45px;"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2023 Fonticons, Inc. -->
                                                    <path
                                                        d="M168 80c-13.3 0-24 10.7-24 24V408c0 8.4-1.4 16.5-4.1 24H440c13.3 0 24-10.7 24-24V104c0-13.3-10.7-24-24-24H168zM72 480c-39.8 0-72-32.2-72-72V112C0 98.7 10.7 88 24 88s24 10.7 24 24V408c0 13.3 10.7 24 24 24s24-10.7 24-24V104c0-39.8 32.2-72 72-72H440c39.8 0 72 32.2 72 72V408c0 39.8-32.2 72-72 72H72zM176 136c0-13.3 10.7-24 24-24h96c13.3 0 24 10.7 24 24v80c0 13.3-10.7 24-24 24H200c-13.3 0-24-10.7-24-24V136zm200-24h32c13.3 0 24 10.7 24 24s-10.7 24-24 24H376c-13.3 0-24-10.7-24-24s10.7-24 24-24zm0 80h32c13.3 0 24 10.7 24 24s-10.7 24-24 24H376c-13.3 0-24-10.7-24-24s10.7-24 24-24zM200 272H408c13.3 0 24 10.7 24 24s-10.7 24-24 24H200c-13.3 0-24-10.7-24-24s10.7-24 24-24zm0 80H408c13.3 0 24 10.7 24 24s-10.7 24-24 24H200c-13.3 0-24-10.7-24-24s10.7-24 24-24z">
                                                    </path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
                                    <div class="card-body">
                                        <div class="row g-0 align-items-center">
                                            <div class="col me-2">
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs">
                                                    <span>acceped appointments</span>
                                                </div>
                                                <div class="text-dark mb-0 fw-bold h5"><span><?php
                                                                                                // Query to count feedbacks
                                                                                                $sqlfeed = "SELECT COUNT(*) AS total FROM appointments WHERE status = 'Accepted'";
                                                                                                $resultfeed = $conn->query($sqlfeed);

                                                                                                if ($resultfeed) {
                                                                                                    $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                                                                                                    echo $row['total'];                  // print the count value
                                                                                                } else {
                                                                                                    echo "Query failed: " . $conn->error;
                                                                                                }
                                                                                                ?></span></div>
                                            </div>
                                            <div class="col-auto"><svg xmlns="http://www.w3.org/2000/svg" width="1em"
                                                    height="1em" viewBox="0 0 20 20" fill="none"
                                                    style="color: rgb(0,15,109);font-size: 45px;">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M10 18C14.4183 18 18 14.4183 18 10C18 5.58172 14.4183 2 10 2C5.58172 2 2 5.58172 2 10C2 14.4183 5.58172 18 10 18ZM7 9C7.55228 9 8 8.55228 8 8C8 7.44772 7.55228 7 7 7C6.44772 7 6 7.44772 6 8C6 8.55228 6.44772 9 7 9ZM14 8C14 8.55228 13.5523 9 13 9C12.4477 9 12 8.55228 12 8C12 7.44772 12.4477 7 13 7C13.5523 7 14 7.44772 14 8ZM13.5355 13.5354C13.9261 13.1449 13.9261 12.5118 13.5355 12.1212C13.145 11.7307 12.5118 11.7307 12.1213 12.1212C10.9497 13.2928 9.05025 13.2928 7.87868 12.1212C7.48816 11.7307 6.85499 11.7307 6.46447 12.1212C6.07394 12.5118 6.07394 13.1449 6.46447 13.5354C8.41709 15.4881 11.5829 15.4881 13.5355 13.5354Z"
                                                        fill="currentColor"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
                                    <div class="card-body">
                                        <div class="row g-0 align-items-center">
                                            <div class="col me-2">
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs">
                                                    <span>rejected appointments</span>
                                                </div>
                                                <div class="text-dark mb-0 fw-bold h5"><span><?php
                                                                                                // Query to count feedbacks
                                                                                                $sqlfeed = "SELECT COUNT(*) AS total FROM appointments WHERE status = 'Rejected'";
                                                                                                $resultfeed = $conn->query($sqlfeed);

                                                                                                if ($resultfeed) {
                                                                                                    $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                                                                                                    echo $row['total'];                  // print the count value
                                                                                                } else {
                                                                                                    echo "Query failed: " . $conn->error;
                                                                                                }
                                                                                                ?></span></div>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-sad-cry"
                                                    style="color: rgb(0,15,109);font-size: 45px;"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End: Chart -->
                    </div>
                </div>
            </div><!-- Start: Footer Dark Multi Column -->
            <footer class="text-body bg-body" data-aos="fade-up" data-bs-theme="dark" style="margin-top: 41px;">
                <div class="container py-4 py-lg-5">
                    <div class="row justify-content-center"><!-- Start: Services -->
                        <div class="col-sm-4 col-md-3 text-center text-lg-start d-flex flex-column"><span><i
                                    class="icon ion-ios-telephone-outline" style="font-size: 25px;"></i>&nbsp;Contact
                                Us</span>
                            <p>+94 078 256 8978<br>+94 078 256 8978</p><span><i class="icon ion-ios-email-outline"
                                    style="font-size: 25px;margin-top: -16px;"></i>&nbsp;Gmail</span>
                            <p style="margin-top: -4px;">probuildcons@gmail.com</p>
                        </div><!-- End: Services --><!-- Start: About -->
                        <div class="col-sm-4 col-md-3 text-center text-lg-start d-flex flex-column"><span><i
                                    class="icon ion-ios-location-outline"
                                    style="font-size: 25px;"></i>&nbsp;Address</span>
                            <p>123 Business Street<br> Baddegama,<br> Galle.<br> Sri Lanka.</p>
                        </div><!-- End: About --><!-- Start: Careers -->
                        <div class="col-sm-4 col-md-3 text-center text-lg-start d-flex flex-column"><span><svg
                                    xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 20 20"
                                    fill="none" style="font-size: 25;">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M12.5858 4.58579C13.3668 3.80474 14.6331 3.80474 15.4142 4.58579C16.1952 5.36683 16.1952 6.63316 15.4142 7.41421L12.4142 10.4142C11.6331 11.1953 10.3668 11.1953 9.58577 10.4142C9.19524 10.0237 8.56208 10.0237 8.17156 10.4142C7.78103 10.8047 7.78103 11.4379 8.17156 11.8284C9.73365 13.3905 12.2663 13.3905 13.8284 11.8284L16.8284 8.82843C18.3905 7.26633 18.3905 4.73367 16.8284 3.17157C15.2663 1.60948 12.7337 1.60948 11.1716 3.17157L9.67156 4.67157C9.28103 5.0621 9.28103 5.69526 9.67156 6.08579C10.0621 6.47631 10.6952 6.47631 11.0858 6.08579L12.5858 4.58579ZM7.58579 9.58579C8.36683 8.80474 9.63316 8.80474 10.4142 9.58579C10.8047 9.97631 11.4379 9.97631 11.8284 9.58579C12.219 9.19526 12.219 8.5621 11.8284 8.17157C10.2663 6.60948 7.73367 6.60948 6.17157 8.17157L3.17157 11.1716C1.60948 12.7337 1.60948 15.2663 3.17157 16.8284C4.73367 18.3905 7.26633 18.3905 8.82843 16.8284L10.3284 15.3284C10.719 14.9379 10.719 14.3047 10.3284 13.9142C9.9379 13.5237 9.30474 13.5237 8.91421 13.9142L7.41421 15.4142C6.63316 16.1953 5.36684 16.1953 4.58579 15.4142C3.80474 14.6332 3.80474 13.3668 4.58579 12.5858L7.58579 9.58579Z"
                                        fill="currentColor"></path>
                                </svg>&nbsp;Quick Links</span>
                            <ul class="list-unstyled">
                                <li><a class="link-body-emphasis" href="#">Terms and Conditions</a></li>
                                <li><a class="link-body-emphasis" href="#">Privacy Policy</a></li>
                                <li><a class="link-body-emphasis" href="#">Refund Policy</a></li>
                            </ul>
                        </div><!-- End: Careers -->
                        <div
                            class="col-lg-3 text-center text-lg-start d-flex flex-column align-items-center order-first align-items-lg-start order-lg-last">
                            <span><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 20 20"
                                    fill="none" style="font-size: 25px;">

                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M3 6C3 4.34315 4.34315 3 6 3H16C16.3788 3 16.725 3.214 16.8944 3.55279C17.0638 3.89157 17.0273 4.29698 16.8 4.6L14.25 8L16.8 11.4C17.0273 11.703 17.0638 12.1084 16.8944 12.4472C16.725 12.786 16.3788 13 16 13H6C5.44772 13 5 13.4477 5 14V17C5 17.5523 4.55228 18 4 18C3.44772 18 3 17.5523 3 17V6Z"
                                        fill="currentColor"></path>
                                </svg><span>Text</span>Country</span>
                            <p>Sri Lanka</p>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center pt-3">
                        <p class="mb-0">© 2025 ProBuild Contraction. All rights reserved.</p>
                        <p style="margin-left: auto;">Sri Lanka</p>
                    </div>
                </div>
            </footer><!-- End: Footer Dark Multi Column -->
        </div>
    </div>
    <div class="modal fade pulse animated" role="dialog" tabindex="-1" id="moda">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <div style="margin: 10%;">
                    <div class="card">
                        <div class="card-body">

                            <?php
                            if (isset($_GET['appointments'])) {
                                // Decode JSON string back into PHP array
                                $appointments = json_decode($_GET['appointments'], true);

                                if (!empty($appointments)) {
                                    foreach ($appointments as $appt) {
                                        echo '<div class="card"><div class="card-body">';
                                        echo '<h6 class="card-title">Appointment Id</h6>';
                                        echo '<p style="margin-left: 20px;">' . htmlspecialchars($appt['id']) . '</p>';

                                        echo '<h6 class="card-title">Name</h6>';
                                        echo '<p style="margin-left: 20px;">' . htmlspecialchars($appt['name']) . '</p>';

                                        echo '<h6 class="card-title">Email</h6>';
                                        echo '<p style="margin-left: 20px;">' . htmlspecialchars($appt['email']) . '</p>';

                                        echo '<h6 class="card-title">Mobile number</h6>';
                                        echo '<p style="margin-left: 20px;">' . htmlspecialchars($appt['mobile']) . '</p>';

                                        echo '<h6 class="card-title">Date</h6>';
                                        echo '<p style="margin-left: 20px;">' . htmlspecialchars($appt['date']) . '</p>';

                                        echo '<h6 class="card-title">Location</h6>';
                                        echo '<p style="margin-left: 20px;">' . htmlspecialchars($appt['location']) . '</p>';

                                        echo '<h6 class="card-title">Description</h6>';
                                        echo '<p style="margin-left: 20px;">' . htmlspecialchars($appt['dis']) . '</p>';
                                        echo '</div></div>';
                                    }
                                } else {
                                    echo "<p>No appointments found.</p>";
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post">
                                <h6 class="card-title">Appointment mint</h6><textarea class="form-control" name="apoim"
                                    style="width: 100%;border-radius: 11px;border-width: 2px;"></textarea>
                                <div style="margin-left: 70%;">

                                    <input type="hidden" name="aid" value="<?php echo $appt['id']; ?>">
                                    <button class="btn btn-primary" type="submit" name="reject"
                                        style="margin-left: 5px;background: rgb(190,0,0);border-radius: 16px;margin-top: 24px;border-style: none;">Reject</button><button
                                        class="btn btn-primary" type="submit" name="accept"
                                        style="margin-left: 5px;background: rgb(0,77,191);border-radius: 16px;margin-top: 24px;border-style: none;">Accept</button>

                                </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade pulse animated" role="dialog" tabindex="-1" id="modal-2"
        style="border-radius: 22px;border-color: rgba(133,135,150,0);background: rgba(255,255,255,0);">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="container" style="background: #ffffff;padding: 28px;border-radius: 22px;">
                    <h4>Customers</h4>
                    <div class="table-responsive" style="background: #ffffff;box-shadow: 0px 4px 5px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>user name</th>
                                    <th>mobile</th>
                                    <th>email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT username, mobile, email FROM signin";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>
                                                                                <td>{$row['username']}</td>
                                                                                <td>{$row['mobile']}</td>
                                                                                <td>{$row['email']}</td>
                                                                            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>No data found</td></tr>";
                                }

                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade pulse animated" role="dialog" tabindex="-1" id="modal-3"
        style="border-radius: 22px;border-color: rgba(133,135,150,0);background: rgba(255,255,255,0);">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="container" style="background: #ffffff;padding: 28px;border-radius: 22px;">
                    <h4>Appointments</h4>
                    <div class="table-responsive" style="background: #ffffff;box-shadow: 0px 4px 5px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>appointment id</th>
                                    <th>customer name</th>
                                    <th>status</th>
                                    <th>location</th>
                                    <th>date</th>
                                    <th>mint</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT appointmentID, fname, status,location,projectdate,appointmentmint FROM appointments ";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>
                                                                                <td>{$row['appointmentID']}</td>
                                                                                <td>{$row['fname']}</td>
                                                                                <td>{$row['status']}</td>
                                                                                <td>{$row['location']}</td>
                                                                                <td>{$row['projectdate']}</td>
                                                                                <td>{$row['appointmentmint']}</td>
                                                                            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>No data found</td></tr>";
                                }

                                ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade pulse animated" role="dialog" tabindex="-1" id="modal-4"
        style="border-radius: 22px;border-color: rgba(133,135,150,0);background: rgba(255,255,255,0);">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="container" style="background: #ffffff;padding: 28px;border-radius: 22px;">
                    <h4>Appointments</h4>
                    <div class="table-responsive" style="background: #ffffff;box-shadow: 0px 4px 5px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>appointment id</th>
                                    <th>customer name</th>
                                    <th>status</th>
                                    <th>location</th>
                                    <th>title</th>
                                    <th>mint</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>admin</td>
                                    <td>admin</td>
                                    <td>admin</td>
                                    <td>admin</td>
                                    <td>admin</td>
                                    <td>admin</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  if (window.location.hash === "#moda") {
    var myModal = new bootstrap.Modal(document.getElementById('moda'));
    myModal.show();
  }
});
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="assets/js/script.min.js?h=d3812afb8bddeb504a0f176804354237"></script>
</body>

</html>