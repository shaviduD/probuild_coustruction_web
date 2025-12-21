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
        if (isset($_POST['uplordimg'])) {
            $title = $_POST['title'];
            $loc = $_POST['location'];
            $discrip = $_POST['dis'];
            $targetDir = "uploads/";

            $fileName = basename($_FILES["i"]["name"]);

            $File = $targetDir . $fileName;

            // Optional: Validate file type and size
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            if (in_array($_FILES["i"]["type"], $allowedTypes) && $_FILES["i"]["size"] <= $maxSize) {
                if (move_uploaded_file($_FILES["i"]["tmp_name"], $File)) {
                    // Save to database
                    $stmt = $conn->prepare("INSERT INTO image (title,location,image,discriptipn) VALUES (?,?,?,?)");
                    $stmt->bind_param("ssss", $title, $loc, $File, $discrip);
                    $stmt->execute();

                    $masscorr = "Image uploaded and saved!";
                    header("Location: portfolio.php?masscorr=" . urlencode($masscorr) . "#modal-5");

                    // echo "<img src='$File' alt='Uploaded Image' style='max-width:300px;'>";
                } else {
                    $mass = "Upload failed.";
                    header("Location: portfolio.php?mass=" . urlencode($mass) . "#modal-5");
                }
            } else {
                $mass = "Invalid file type or size too large.";
                header("Location: portfolio.php?mass=" . urlencode($mass) . "#modal-5");
                exit();
            }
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css?h=e1f09809726ae8fa12aab2b9093f07c1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
</head>

<body id="page-top">
    <div id="wrapper">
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
                    <li class="nav-item"><a class="nav-link" href="appoinments.php"><i
                                class="fas fa-user"></i><span>Customers &amp; appontments</span></a></li>
                    <li class="nav-item"><a class="nav-link active" href="portfolio.php"><i
                                class="fas fa-table"></i><span>Portfolio</span></a></li>
                                <li>
                                    <a href="../../web/log/log.php"><button class="btn" >
                                        log out
                                    </button></a>
                                </li>
                </ul>
                <div class="text-center d-none d-md-inline">
                    <button class="btn rounded-circle border-0"
                        id="sidebarToggle" type="button"></button></div>
            </div>
        </nav>
        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-expand bg-white shadow mb-4 topbar" data-aos="fade-up">
                    <div class="container-fluid">
                        <h1 class="pulse animated" style="font-weight: bold; color:green;">HELLO ADMIN<i
                                class="fas fa-user-circle"></i></h1>
                    </div>
                </nav>
                <div class="container-fluid">
                    <div style="background: #f7f7f7;padding: 5px;border-radius: 20px;box-shadow: 0px 1px 4px;">
                        <div class="d-sm-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
                            <h3 class="text-dark mb-0" style="font-weight: bold;">Portfolio Maintains</h3><a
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
                                                    <span>Total feedbacks</span>
                                                </div>
                                                <div class="text-dark mb-0 fw-bold h5"><span>
                                                        <?php
                                                        // Query to count feedbacks
                                                        $sqlfeed = "SELECT COUNT(*) AS total FROM feedbacks";
                                                        $resultfeed = $conn->query($sqlfeed);

                                                        if ($resultfeed) {
                                                            $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                                                            echo $row['total'];                  // print the count value
                                                        } else {
                                                            echo "Query failed: " . $conn->error;
                                                        }
                                                        ?></span></div>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-comment-dots"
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
                                        <h6 class="text-primary m-0 fw-bold">Project feedbacks</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="card shadow mb-4">
                                            <div class="card-header py-3"><!-- Start: Navbar White -->
                                                <nav class="navbar navbar-expand bg-white shadow mb-4 topbar">
                                                    <div class="container-fluid">
                                                        <form action="" method="post">
                                                            <h6 class="text-primary m-0 fw-bold">Filter by project id with Feedbacks</h6>
                                                            <div class="input-group mb-3">

                                                                <select name="feedbackUser" id="feedbackDropdown" class="mt-2" style="height: 40px;">
                                                                    <option value="null"> Select id</option>
                                                                    <?php
                                                                    // Prepare and execute query
                                                                    $stmt = $conn->prepare("SELECT DISTINCT  projectid FROM feedbacks");
                                                                    $stmt->execute();
                                                                    $result = $stmt->get_result();

                                                                    if ($result && $result->num_rows > 0) {
                                                                        while ($row = $result->fetch_assoc()) {
                                                                            echo '<option value="' . htmlspecialchars($row['projectid']) . '">'
                                                                                . htmlspecialchars($row['projectid']) . '</option>';
                                                                        }
                                                                    } else {
                                                                        echo '<option value="">No data found</option>';
                                                                    }
                                                                    ?>
                                                                </select>

                                                                <button type="submit" class="btn btn-primary mt-2" name="profedbk">Filter</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </nav><!-- End: Navbar White -->
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>name</th>
                                                                <th>email</th>
                                                                <th>feedback</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                                                if (isset($_POST['profedbk'])) {

                                                                    $proid = $_POST['feedbackUser'];


                                                                    // Prepare statement to fetch hashed password
                                                                    $sql = "SELECT name,email,feedback FROM feedbacks WHERE projectid = $proid";

                                                                    $result = $conn->query($sql);

                                                                    if ($result->num_rows > 0) {
                                                                        while ($row = $result->fetch_assoc()) {
                                                                            echo "<tr>
                                                                                <td>{$row['name']}</td>
                                                                                <td>{$row['email']}</td>
                                                                                <td>{$row['feedback']}</td>
                                                                            </tr>";
                                                                        }
                                                                    } else {
                                                                        echo "<tr><td colspan='3'>No data found</td></tr>";
                                                                    }
                                                                }
                                                            }
                                                            ?>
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

                                    <div class="card-header align-items-center">




                                    </div>
                                    <div class="card" style="margin-top: 47px;border-radius: 16px;">
                                        <div class="card-body">
                                            <div style="display: flex;">
                                                <h6 style="font-weight: bold;font-style: italic;">result</h6>
                                                        
                                            </div>
                                        </div>
                                        <div class="card-group" data-aos="fade-up"
                                            style="margin-right: 15%;margin-left: 15%;border-style: none;margin-bottom: 53px;">
                                            <div class="card"
                                                style="border-width: 2px;margin-right: 2%;margin-left: 2%;">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End: Chart -->
                    </div>
                    <div
                        style="background: #f7f7f7;padding: 5px;border-radius: 20px;box-shadow: 0px 1px 4px;margin-top: 30px;">
                        <div class="d-sm-flex justify-content-between align-items-center mb-4">
                            <h3 class="text-dark mb-0" style="font-weight: bold;">Portfolio management</h3><a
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
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs"><span>all
                                                        projects</span></div>
                                                <div class="text-dark mb-0 fw-bold h5"><span>100</span></div>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-expand"
                                                    style="color: rgb(0,15,109);font-size: 45px;"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-3 mb-4">
                                <div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
                                    <div class="card-body">
                                        <div class="row g-0 align-items-center">
                                            <div class="col me-2">
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs">
                                                    <span>Compleated projects</span>
                                                </div>
                                                <div class="text-dark mb-0 fw-bold h5"><span>75</span></div>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-leaf"
                                                    style="color: rgb(0,15,109);font-size: 45px;"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-3 mb-4">
                                <div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
                                    <div class="card-body">
                                        <div class="row g-0 align-items-center" data-aos="fade-up">
                                            <div class="col me-2">
                                                <div class="text-uppercase text-primary mb-1 fw-bold text-xs">
                                                    <span>pendin projects</span>
                                                </div>
                                                <div class="text-dark mb-0 fw-bold h5"><span>25</span></div>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-leaf"
                                                    style="color: rgb(0,15,109);font-size: 45px;"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- Start: Chart -->
                        <div class="row" data-aos="fade-up">
                            <div class="col-lg-7 col-xl-8">
                                <div class="card shadow mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="text-primary m-0 fw-bold">New Project</h6>
                                    </div>
                                    <div class="card-body" style="padding: 0px;padding-top: 0px;padding-right: 0px;">
                                        <div class="card"
                                            style="margin-left: 2%;margin-top: 2%;border-style: none;background: rgba(255,255,255,0);margin-right: 2%;margin-bottom: 2%;">
                                            <div class="card-body"
                                                style="background: #0c273a;border-style: none;border-radius: 27px;">
                                                <p
                                                    style="color: rgb(255,255,255);font-family: Agbalumo, serif;font-size: 18px;margin-bottom: 0px;">
                                                    Probuild construction</p>
                                                <p class="card-text"
                                                    style="font-size: 47px;font-weight: bold;font-family: Alatsi, sans-serif;color: rgb(255,255,255);">
                                                    Update Your Portfolio</p><button class="btn btn-primary"
                                                    type="button"
                                                    style="margin-right: auto;margin-left: auto;background: rgb(255,255,255);color: rgb(0,0,0);width: 192px;font-weight: bold;border-style: none;border-color: rgb(0,0,0);border-radius: 12px;"
                                                    data-bs-target="#modal-5" data-bs-toggle="modal">Upload
                                                    image&nbsp;<i class="icon ion-arrow-right-c"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col" style="margin-left: auto;">
                                <div class="card shadow py-2 pulse animated border-left-primary">
                                    <div class="card-body"><span>About Update</span>
                                        <div>
                                            <form><input class="form-control" type="file" name="i1">
                                                <input class="form-control" type="file" name="i2">
                                                <input class="form-control" type="file" name="i3">
                                                <select name="fruits" id="fruitDropdown">
                                                    <option value="">-- Select a fruit --</option>
                                                    <option value="apple">Apple</option>
                                                    <option value="banana">Banana</option>
                                                    <option value="orange">Orange</option>
                                                    <option value="mango">Mango</option>
                                                </select>

                                                <button
                                                    class="btn" type="button"
                                                    style="color: rgb(255,255,255);background: #003d76;border-style: none;border-radius: 12px;" name="aboutupdate">upload</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="card shadow py-2 pulse animated border-left-primary">
                                    <div class="card-body" style="width: 100%;"><span>Slider Update</span>
                                        <div>
                                            <form><input class="form-control" type="file"><input class="form-control"
                                                    type="file"><input class="form-control" type="file"><button
                                                    class="btn" type="button"
                                                    style="color: rgb(255,255,255);background: #003d76;border-style: none;border-radius: 12px;">upload</button>
                                            </form>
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
    <div class="modal fade pulse animated" role="dialog" tabindex="-1" id="modal-1">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form>
                    <div style="margin: 10%;">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Appointment Id</h6>
                                <p style="margin-left: 20px;">0001</p>
                                <h6 class="card-title">Title</h6>
                                <p style="margin-left: 20px;">School building</p>
                                <h6 class="card-title">Date</h6>
                                <p style="margin-left: 20px;">2025 / 12 / 12</p>
                                <h6 class="card-title">Time</h6>
                                <p style="margin-left: 20px;">8.56 A.M</p>
                                <h6 class="card-title">Location</h6>
                                <p style="margin-left: 20px;">Galle</p>
                                <h6 class="card-title">Discription</h6>
                                <p style="margin-left: 20px;">A construction appointment is a scheduled meeting between
                                    a client <br>and a contractor or construction professional to discuss, plan, or
                                    initiate a <br>building project. It typically involves reviewing project details
                                    such as site <br>location, design plans, budget estimates, timelines, and required
                                    permits. <br>The appointment may include site inspections, material selections, and
                                    <br>clarification of roles and responsibilities. It ensures clear communication,
                                    <br>aligns expectations, and sets the foundation for a successful project.
                                    <br>Whether it's for residential, commercial, or industrial construction, this
                                    <br>meeting is essential for coordinating logistics, addressing concerns, and
                                    <br>confirming next steps before work begins. Proper documentation is often
                                    <br>prepared during this time.
                                </p>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Appointment mint</h6><textarea class="form-control"
                                    style="width: 100%;border-radius: 11px;border-width: 2px;"></textarea>
                                <div style="margin-left: 70%;"><button class="btn btn-primary" type="button"
                                        style="margin-left: 5px;background: rgb(190,0,0);border-radius: 16px;margin-top: 24px;border-style: none;">Reject</button><button
                                        class="btn btn-primary" type="button"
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
                    <h4>Feedbacks</h4>
                    <div class="table-responsive" style="background: #ffffff;box-shadow: 0px 4px 5px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>feedback id</th>
                                    <th>project id</th>
                                    <th>email</th>
                                    <th>feedback</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php




                                // Prepare statement to fetch hashed password
                                $sql = "SELECT id,projectid,email,feedback FROM feedbacks";

                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>
                                                                                <td>{$row['id']}</td>
                                                                                <td>{$row['projectid']}</td>
                                                                                <td>{$row['email']}</td>
                                                                                <td>{$row['feedback']}</td>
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
    <div class="modal fade bg-opacity-50 pulse animated" role="dialog" tabindex="-1" id="modal-5" data-bs-theme="light"
        style="filter: blur(0px);backdrop-filter: blur(10px) brightness(79%);-webkit-backdrop-filter: blur(10px) brightness(79%);">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="" method="post" enctype="multipart/form-data" id="imageup">
                    <h1
                        style="font-size: 30px;margin-left: 31px;margin-top: 25px;margin-bottom: 31px;color: rgb(0,45,91);font-family: Alata, sans-serif;font-weight: bold;">
                        Upload your image</h1>
                    <div class="card" style="border-style: none;">
                        <div class="card-body"
                            style="margin-left: 40px;background: linear-gradient(94deg, #bbeaff, rgba(0,62,106,0.66));border-radius: 18px;margin-right: 40px;margin-bottom: 40px;border-style: none;">
                            <i class="icon ion-images" style="font-size: 19px;"></i><span>&nbsp;Update your portfolio
                                .<br> Enjoy with your customer feedbaks.</span>
                            <?php
                            if (isset($_GET['mass'])) {
                                $u = $_GET['mass'];
                                echo '<p style="color:red;">' . $u . '</p>';
                            } elseif (isset($_GET['masscorr'])) {
                                $u = $_GET['masscorr'];
                                echo '<p style="color:green;">' . $u . '</p>';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card-group" style="border-style: none;">
                        <div class="card" style="border-style: none;">
                            <div class="card-body" style="border-style: none;"><label class="form-label"
                                    style="font-weight: bold;margin-left: 15px;">Title</label><input
                                    class="form-control" type="text" placeholder="title" name="title"
                                    style="border-width: 2px;margin-left: auto;margin-right: auto;border-radius: 11px;"><label
                                    class="form-label" style="font-weight: bold;margin-left: 15px;">Image drop
                                    hear</label><input class="form-control" type="file" name="i"
                                    style="height: 147px;border-width: 2px;border-radius: 11px;"></div>
                        </div>
                        <div class="card" style="border-style: none;">
                            <div class="card-body" style="border-style: none;"><label class="form-label"
                                    style="font-weight: bold;margin-left: 15px;">Location</label><input
                                    class="form-control" type="text" placeholder="location" name="location"
                                    style="border-width: 2px;margin-left: auto;margin-right: auto;border-radius: 11px;"><label
                                    class="form-label"
                                    style="font-weight: bold;margin-left: 15px;">Description</label><textarea
                                    class="form-control"
                                    style="border-radius: 11px;border-width: 2px;height: 147px;" name="dis"></textarea></div>
                        </div>
                    </div>
                    <div class="card" style="border-style: none;"><button class="btn btn-primary" type="submit"
                            style="width: 126px;border-style: none;border-radius: 40px;margin-bottom: 20px;margin-top: 20px;margin-right: auto;margin-left: auto;padding: 14px 12px;" name="uplordimg">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="assets/js/script.min.js?h=d3812afb8bddeb504a0f176804354237"></script>
</body>

</html>