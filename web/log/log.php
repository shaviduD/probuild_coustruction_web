<?php
session_start();

$servername = "localhost";
$dbuser     = "root";
$dbpass     = "";
$database   = "probuild";

// Create connection
$conn = mysqli_connect($servername, $dbuser, $dbpass, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {

        $username = $_POST['username'];
        $password = $_POST['password'];

        // Prepare statement to fetch hashed password
        $stmt = $conn->prepare("SELECT Password FROM signin WHERE Username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();

            // Verify password
            if ($password == $hashed_password) {
                $_SESSION['username'] = $username;

                // Redirect to dashboard or home page
                header("Location:../home/index.php");
                exit();
            } else {

                $errorlog = "Invalid password";
                header("Location: log.php?errorlog=" . urlencode($errorlog) . "#modal-2");
                exit();
            }
        } else {
            //
            if ($username == "admin") {
                if ($password == "123") {
                    $_SESSION['username'] = $username;

                    // Redirect to dashboard or home page
                    header("Location:../../admin/php/appoinments.php");
                    exit();
                } else {

                    $errorlog = "Invalid password";
                    header("Location: log.php?errorlog=" . urlencode($errorlog) . "#modal-2");
                    exit();
                }
            } else {
                $erroruser = "Invalid username";
                header("Location: log.php?erroruser=" . urlencode($erroruser) . "#modal-2");
                exit();
            }
            //
            $erroruser = "Invalid username";
            header("Location: log.php?erroruser=" . urlencode($erroruser) . "#modal-2");
            exit();
        }
    } elseif (isset($_POST['signin'])) {

        $fname    = $_POST['fname'];
        $lname    = $_POST['lname'];
        $email    = $_POST['email'];
        $number   = $_POST['number'];
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Enable exceptions for mysqli
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $stmt = $conn->prepare("INSERT INTO signin (First_Name,Last_Name,Email,Mobile,Username,Password) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("ssssss", $fname, $lname, $email, $number, $username, $password);
            $stmt->execute();

            $done = "Registration successful";
            header("Location: log.php?done=" . urlencode($done) . "#modal-3");
            exit();
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                // Friendly duplicate message
                $done = "Username or Email already exists. Please choose another.";
            } else {
                // Generic error
                $done = "Registration failed. Please try again.";
            }
            header("Location: log.php?done=" . urlencode($done) . "#modal-3");
            exit();
        }

        $stmt->close();
        $conn->close();
    }
}
?>


<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Welcome to PRObuild</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css?h=8087a23abd8eb34f5d0e1e489d32ed8c">
    <style>
        .a {
            text-decoration: none;
            color: #ffffff;
        }
    </style>

</head>

<body style="background: #ffffff;">
    <nav class="navbar navbar-expand-md fixed-top"
        style="color: rgb(0,0,0);box-shadow: 0px 9px 20px;background: rgba(0,13,40,0.54);border-style: none;">
        <div class="container-fluid"><img class="img-fluid" width="3695" height="960"
                src="assets/img/logowhiteblue.png?h=14d85cae29f5340498d9e2ec0eb6a897"
                style="width: auto;height: 30px;box-shadow: 0px 0px;"><button data-bs-toggle="collapse"
                class="navbar-toggler" data-bs-target="#navcol-1"><span class="visually-hidden">Toggle
                    navigation</span><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navcol-1" style="border-style: none;color: rgb(255,255,255);">
                <ul class="navbar-nav" style="margin-right: Uto;margin-left: auto;">
                    <li class="nav-item" data-bss-hover-animate="pulse" style="color: #ffffff;"><a
                            class="nav-link active" href="#home" style="color: #ffffff;">Home</a></li>
                    <li class="nav-item" data-bss-hover-animate="pulse" style="color: #ffffff;"><a class="nav-link"
                            href="../port/index.php" style="color: #ffffff;">Gallery</a></li>
                    <li class="nav-item" data-bss-hover-animate="pulse" style="color: #ffffff;"><a class="nav-link"
                            href="#about" style="color: #ffffff;">About</a></li>
                    <li class="nav-item" data-bss-hover-animate="pulse" style="color: #ffffff;"><a class="nav-link"
                            href="#contact" style="color: #ffffff;">Contact</a></li>
                </ul><button class="btn btn-primary" data-bss-hover-animate="pulse" type="button"
                    style="background: rgba(13,110,253,0);color: #ffffff;border-color: rgb(255,255,255);margin-left: auto;"
                    data-bs-target="#modal-2" data-bs-toggle="modal">Log In</button>
            </div>
        </div>
    </nav><!-- Start: Banner Heading Image -->
    <section class="py-4 py-xl-5" data-aos="fade-up" id="home"
        style="margin-top: -56px;background: url(&quot;assets/img/bod.jpg?h=1f7b31b8873d16fdb965078a5c590a15&quot;) top / cover no-repeat;">
        <!-- Start: 1 Row 2 Columns -->
        <div class="container" style="border-style: none;margin-top: 63px;">
            <div class="row g-0"
                style="border-style: none;border-color: rgb(255,255,255);background: rgba(7,76,255,0);">
                <div class="col-md-6" style="border-style: none;">
                    <div class="text-white p-md-5 ps-4 pe-4 pt-2 pb-4" style="border-style: none;">
                        <h2 class="fw-bold text-white mb-3"><img class="img-fluid ms-0 me-0 pt-0" width="3695"
                                height="960" src="assets/img/logowhiteblue.png?h=14d85cae29f5340498d9e2ec0eb6a897"
                                style="width: 341px;"><br> Build bold<br> landmarks, guided<br> by transparent<br>
                            project control.<br><br></h2>
                        <p class="mb-4"><br> Constructiva aligns planners, engineers, and clients from<br> tender to
                            handover with a unified management portal and<br> on-site expertise.<br><br></p>
                        <div class="my-3"><a class="btn btn-primary btn-lg me-2" role="button"
                                data-bss-hover-animate="pulse" href="#"
                                style="border-radius: 96px;background: rgb(39,97,205);border-style: none;"
                                data-bs-target="#modal-1" data-bs-toggle="modal">Book Appointment</a><a
                                class="btn btn-light btn-lg" role="button" data-bss-hover-animate="pulse" href="../port/index.php"
                                style="border-radius: 96px;border-style: none;background: rgb(255,255,255);">View
                                Portfolio</a></div>
                    </div>
                </div>
                <div class="col-md-6 order-first order-md-last" style="min-height: 250px;"><img class="img-fluid"
                        width="800" height="500" data-bss-hover-animate="pulse"
                        src="assets/img/buildingcon.jpg?h=78c21eca27459185f2fafcb5f552e8ed"
                        style="margin-top: 121px;border-radius: 60px;width: 429px;"></div>
            </div>
        </div><!-- End: 1 Row 2 Columns -->
    </section><!-- End: Banner Heading Image -->
    <div class="card-group" data-aos="fade-up"
        style="padding-top: 62px;margin: 10px;margin-right: 10%;margin-left: 10%;box-shadow: 0px 0px;margin-bottom: 35px;">
        <div class="card" data-bss-hover-animate="pulse"
            style="border-radius: 21px;margin-right: 15px;margin-left: 15px;border-style: none;box-shadow: 0px 8px 15px rgba(0,0,0,0.3);transition: ease;transform: perspective(0px);">
            <div class="card-body">
                <h2 class="card-title"
                    style="text-align: center;font-family: Alexandria, sans-serif;font-weight: bold;color: rgb(0,61,122);">
                    <?php
                    // Query to count feedbacks
                    $sqlfeed = "SELECT COUNT(*) AS total FROM image";
                    $resultfeed = $conn->query($sqlfeed);

                    if ($resultfeed) {
                        $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                        echo $row['total'];                  // print the count value
                    } else {
                        echo "Query failed: " . $conn->error;
                    }
                    ?></h2>
                <p class="card-text" style="font-weight: bold;text-align: center;">Compleate Projects</p>
            </div>
        </div>
        <div class="card" data-bss-hover-animate="pulse"
            style="border-radius: 21px;margin-right: 15px;margin-left: 15px;border-style: none;box-shadow: 0px 8px 15px rgba(0,0,0,0.3);transition: ease;transform: perspective(0px);">
            <div class="card-body">
                <h2 class="card-title"
                    style="text-align: center;font-family: Alexandria, sans-serif;font-weight: bold;color: rgb(0,61,122);">
                    <?php
                    // Query to count feedbacks
                    $sqlfeed = "SELECT COUNT(appointmentiD) AS total FROM appointments WHERE status = 'pending'";
                    $resultfeed = $conn->query($sqlfeed);

                    if ($resultfeed) {
                        $row = $resultfeed->fetch_assoc();   // fetch result as associative array
                        echo $row['total'];                  // print the count value
                    } else {
                        echo "Query failed: " . $conn->error;
                    }
                    ?></h2>
                <p class="card-text" style="font-weight: bold;text-align: center;">Pending Projects</p>
            </div>
        </div>
        <div class="card" data-bss-hover-animate="pulse"
            style="border-radius: 21px;margin-right: 15px;margin-left: 15px;border-style: none;box-shadow: 0px 8px 15px rgba(0,0,0,0.3);transition: ease;transform: perspective(0px);">
            <div class="card-body">
                <h2 class="card-title"
                    style="text-align: center;font-family: Alexandria, sans-serif;font-weight: bold;color: rgb(0,61,122);">
                    100%</h2>
                <p class="card-text" style="font-weight: bold;text-align: center;">Accuracy</p>
            </div>
        </div>
        <div class="card" data-bss-hover-animate="pulse"
            style="border-radius: 21px;margin-right: 15px;margin-left: 15px;border-style: none;box-shadow: 0px 8px 15px rgba(0,0,0,0.3);transition: ease;transform: perspective(0px);">
            <div class="card-body">
                <h2 class="card-title"
                    style="text-align: center;font-family: Alexandria, sans-serif;font-weight: bold;color: rgb(0,61,122);">
                    100%</h2>
                <p class="card-text" style="font-weight: bold;text-align: center;">Customer Trust</p>
            </div>
        </div>
    </div><!-- Start: Banner Heading -->
    <section class="py-4 py-xl-5" data-aos="fade-up">
        <div class="container">
            <h1 class="mt-0 mb-0 pb-0" id="about" style="color: rgb(0,0,0);text-align: center;font-weight: bold;">
                <br><strong><span style="color: rgb(74, 74, 74);">Our Projects</span></strong><br><br>
            </h1>
            <p class="mb-4" style="text-align: center;margin-top: -55px;"><br>Explore a few of the spaces we delivered
                with collaborative planning, tight<br> quality control, and transparent reporting.<br><br></p>
        </div>
    </section><!-- End: Banner Heading -->
    <div class="card-group" data-aos="fade-up" style="margin-right: 10%;margin-left: 10%;">
        <div class="card" data-bss-hover-animate="pulse"
            style="margin-right: 10px;height: 727px;border-radius: 26px;background: linear-gradient(180deg, #001447 9%, rgba(0,0,0,0) 66%), url(&quot;assets/img/construction-2530759_1920.jpg?h=8c64b9bbeae2ad9e9a6f1d589eba6402&quot;) top / cover no-repeat;border-style: none;">
            <div class="card-body">
                <h4 class="card-title" style="color: rgb(255,255,255);font-weight: bold;text-align: center;">Hotel</h4>
                <p class="card-text" style="color: rgb(255,255,255);text-align: center;">Nullam id dolor id nibh
                    ultricies vehicula ut id elit. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id
                    elit non mi porta gravida at eget metus.</p>
            </div>
        </div>
        <div class="card" data-bss-hover-animate="pulse"
            style="margin-right: 10px;height: 727px;border-radius: 26px;background: linear-gradient(180deg, #001447 9%, rgba(0,0,0,0) 66%), url(&quot;assets/img/imgi_262_scaffold-14253_1280.jpg?h=707262f979d4d30465aefd3daf15bda2&quot;) top / cover no-repeat;border-style: none;">
            <div class="card-body">
                <h4 class="card-title" style="color: rgb(255,255,255);font-weight: bold;text-align: center;">School</h4>
                <p class="card-text" style="color: rgb(255,255,255);text-align: center;">Nullam id dolor id nibh
                    ultricies vehicula ut id elit. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id
                    elit non mi porta gravida at eget metus.</p>
            </div>
        </div>
        <div class="card" data-bss-hover-animate="pulse"
            style="margin-right: 10px;height: 727px;border-radius: 26px;background: linear-gradient(180deg, #001447 9%, rgba(0,0,0,0) 66%), url(&quot;assets/img/modern-city-construction-site.jpg?h=4439598eb94f43a37363cab4a0809c43&quot;) top / cover no-repeat;border-style: none;">
            <div class="card-body">
                <h4 class="card-title" style="color: rgb(255,255,255);font-weight: bold;text-align: center;">Company
                </h4>
                <p class="card-text" style="color: rgb(255,255,255);text-align: center;">Nullam id dolor id nibh
                    ultricies vehicula ut id elit. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id
                    elit non mi porta gravida at eget metus.</p>
            </div>
        </div>
    </div><!-- Start: Banner Heading -->
    <section class="py-4 py-xl-5" data-aos="fade-up">
        <div class="container">
            <h1 id="contact" style="text-align: center;font-weight: bold;margin-top: 23px;margin-bottom: 6px;">Contact
            </h1>
        </div>
    </section><!-- End: Banner Heading -->
    <div class="card-group" data-aos="fade-up" style="margin-right: 10%;margin-left: 10%;border-style: none;">
        <div class="card"
            style="background: #001f3b;border-top-left-radius: 35px;border-top-right-radius: 35px;border-bottom-right-radius: 35px;border-bottom-left-radius: 35px;height: 510px;">
            <div class="card-body">
                <h4 class="card-title"
                    style="color: rgb(255,255,255);font-family: Alexandria, sans-serif;margin-left: 8px;margin-top: 20px;">
                    <br> Let’s build<br> with<br><br>
                </h4><img
                    src="assets/img/logowhiteblue.png?h=14d85cae29f5340498d9e2ec0eb6a897" width="241" height="62"
                    style="margin-top: -23px;">
                <p class="card-text" style="color: rgb(255,255,255);margin-left: 9px;margin-top: 1px;">Schedule your
                    strategy session<br> Share project requirements, review timelines, and see a live demo of our
                    construction<br> management portal.&nbsp;</p><button class="btn btn-primary" type="button"
                    style="margin-left: 11px;margin-top: 6px;background: rgb(0,42,103);border-style: none;border-radius: 22px;padding: 10px 12px;width: 126px;margin-bottom: auto;">Call
                    now</button><button class="btn btn-primary" type="button"
                    style="margin-right: 0px;margin-left: 15px;margin-top: 6px;background: rgb(255,255,255);color: rgb(0,31,59);font-weight: bold;border-style: none;border-radius: 22px;padding: 10px 12px;width: 126px;margin-bottom: auto;">Send
                    mail</button>
            </div>
        </div>
        <div class="card"
            style="background: rgba(255,255,255,0);opacity: 1;backdrop-filter: opacity(1) contrast(100%);-webkit-backdrop-filter: opacity(1) contrast(100%);border-style: none;border-color: rgba(33,37,41,0);border-radius: 38px;">
            <div class="card-body"
                style="border-radius: 33;border-style: none;border-color: var(--bs-info);text-shadow: 0px 0px;">
                <div class="card"
                    style="background: rgb(247,244,244);border-radius: 30px;border-style: none;box-shadow: 0px 4px 17px rgba(33,37,41,0.33);margin-top: -8px;margin-bottom: 5px;width: 301px;">
                    <div class="card-body" style="height: 172px;"><i class="icon ion-ios-location"
                            style="font-size: 30px;margin-top: -6px;"></i>
                        <h4 class="card-title"
                            style="font-size: 15px;font-weight: bold;margin-left: 30px;margin-top: -6px;">Head Office
                        </h4>
                        <p class="card-text" style="margin-left: 30px;font-size: 15px;margin-top: -6px;">123 Business
                            Street<br> Baddegama<br> Galle<br> Sri Lanka</p>
                    </div>
                </div>
                <div class="card"
                    style="background: rgb(247,244,244);border-radius: 30px;border-style: none;box-shadow: 0px 4px 17px rgba(33,37,41,0.33);margin-top: 5px;margin-bottom: 5px;width: 301px;">
                    <div class="card-body"><i class="icon ion-ios-telephone" style="font-size: 30px;"></i>
                        <h4 class="card-title"
                            style="font-size: 15px;font-weight: bold;margin-left: 30px;margin-top: -6px;">Talk to Us
                        </h4>
                        <h6 class="text-muted card-subtitle mb-2"></h6>
                        <p class="card-text" style="margin-left: 30px;font-size: 15px;margin-top: -6px;">+94 078 256
                            8978<br> probuildcons@gmail.com</p>
                    </div>
                </div>
                <div class="card"
                    style="background: rgb(247,244,244);border-radius: 30px;border-style: none;box-shadow: 0px 4px 17px rgba(33,37,41,0.33);margin-top: 5px;margin-bottom: 5px;width: 301px;">
                    <div class="card-body"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em"
                            height="1em" fill="currentColor"
                            style="font-size: 30px;"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) Copyright 2023 Fonticons, Inc. -->
                            <path
                                d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120V256c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2V120c0-13.3-10.7-24-24-24s-24 10.7-24 24z">
                            </path>
                        </svg>
                        <h4 class="card-title"
                            style="font-weight: bold;font-size: 15px;margin-left: 30px;margin-top: -8px;">Office Hours
                        </h4>
                        <p class="card-text" style="margin-left: 30px;font-size: 15px;margin-top: -8px;">Mon – Fri:
                            08:30 –<br> 18:00<br> Sat: 09:00 – 14:00</p>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- Start: Footer Dark Multi Column -->
    <footer class="text-body bg-body" data-bs-theme="dark" style="margin-top: 41px;">
        <div class="container py-4 py-lg-5">
            <div class="row justify-content-center"><!-- Start: Services -->
                <div class="col-sm-4 col-md-3 text-center text-lg-start d-flex flex-column"><span><i
                            class="icon ion-ios-telephone-outline" style="font-size: 25px;"></i>&nbsp;Contact Us</span>
                    <p>+94 078 256 8978<br>+94 078 256 8978</p><span><i class="icon ion-ios-email-outline"
                            style="font-size: 25px;margin-top: -16px;"></i>&nbsp;Gmail</span>
                    <p style="margin-top: -4px;">probuildcons@gmail.com</p>
                </div><!-- End: Services --><!-- Start: About -->
                <div class="col-sm-4 col-md-3 text-center text-lg-start d-flex flex-column"><span><i
                            class="icon ion-ios-location-outline" style="font-size: 25px;"></i>&nbsp;Address</span>
                    <p>123 Business Street<br> Baddegama,<br> Galle.<br> Sri Lanka.</p>
                </div><!-- End: About --><!-- Start: Careers -->
                <div class="col-sm-4 col-md-3 text-center text-lg-start d-flex flex-column"><span><svg
                            xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 20 20" fill="none"
                            style="font-size: 25;">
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
    <div class="modal fade" role="dialog" tabindex="-1" id="modal-1"
        style="backdrop-filter: blur(4px);-webkit-backdrop-filter: blur(4px);">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Special Notice</h4><button class="btn-close" type="button"
                        aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>You must login for booking appointments</p>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button"
                        data-bs-dismiss="modal">Close</button><button class="btn btn-primary" type="button"
                        data-bs-target="#modal-2" data-bs-toggle="modal">Log In</button></div>
            </div>
        </div>
    </div>
    <div class="modal fade" role="dialog" tabindex="-1" id="modal-2"
        style="backdrop-filter: blur(4px);-webkit-backdrop-filter: blur(4px);height: 100%;border-style: none;background: url(&quot;assets/img/logimg.jpg?h=6bb90c8094564ef05e96470b0b94d2b4&quot;) top / cover no-repeat;">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="text-center" id="info"
                    style="border-style: none;border-radius: 20px;background: rgba(0,0,0,0.6);backdrop-filter: opacity(1) blur(0px);-webkit-backdrop-filter: opacity(1) blur(0px);max-width: 400px;">
                    <img id="ventaspro-logo" src="assets/img/logowhiteblue.png?h=14d85cae29f5340498d9e2ec0eb6a897"
                        width="200" style="margin-bottom: -14px;width: 280px;">
                    <h3 class="text-center"></h3>
                    <p class="text-center" style="font-size: 22px;font-family: Alata, sans-serif;margin-bottom: -24px;">
                        Welcome Back,</p>
                    <form class="text-start" id="form-login" action="" method="post">
                        <div class="mb-3"><label class="form-label" id="lbl-usuario" for="txt-usuario"
                                style="font-size: 15px;margin-left: auto;margin-right: auto;">Username</label><input
                                class="form-control" type="text" id="txt-usuario" style="height: 43px;"
                                placeholder="username" name="username">
                            <?php
                            if (isset($_GET['erroruser'])) {
                                $u = $_GET['erroruser']; // "Invalid username"
                                echo '<p style="color:rgba(255, 75, 75, 1);">' . $u . '</p>';
                            }
                            ?></div>
                        <div class="mb-3"><label class="form-label" id="lbl-password" for="txt-password"
                                style="font-size: 15px;margin-left: auto;margin-right: auto;">Password</label><input
                                class="form-control" type="password" id="txt-password" style="height: 43px;"
                                placeholder="password" name="password">
                            <?php if (isset($_GET['errorlog'])) {
                                $p = $_GET['errorlog']; // "Invalid password"
                                echo '<p style="color:rgba(255, 75, 75, 1);">' . $p . '</p>';
                            }
                            ?></div>
                        <button class="btn btn-primary d-block mx-auto" id="btn-sesion" type="submit"
                            style="--bs-primary: #256db4;--bs-primary-rgb: 37,109,180;background: #2761cd;width: 88px;margin-top: 9px; margin-left:auto; margin-right:auto;" name="login">Log
                            In</button>
                    </form>
                    <p style="margin-top: 8px;">You don't have an account?&nbsp;<a href="#"
                            style="color: rgb(136,205,255);" data-bs-target="#modal-3" data-bs-toggle="modal">click
                            here</a></p><img class="img-fluid" width="2554" height="791"
                        src="assets/img/pngwing.com%20(3).png?h=d8d0b5b57dde38474b1878a0c16dba9c">
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" role="dialog" tabindex="-1" id="modal-3"
        style="background: url(&quot;assets/img/logimg.jpg?h=6bb90c8094564ef05e96470b0b94d2b4&quot;) top / cover no-repeat;--bs-body-bg: rgba(255,255,255,0);backdrop-filter: grayscale(0%);-webkit-backdrop-filter: grayscale(0%);">
        <div class="modal-dialog" role="document">
            <div class="modal-content"><!-- Start: VentasPro Contact Form -->
                <div class="bg-transparent" id="main" style="background: rgba(0,0,0,0.46);">
                    <div class="text-center" id="info-1"
                        style="padding: 61px;border-style: none;background: rgba(0,0,0,0.45);border-radius: 20px;"><img
                            id="ventaspro-logo-1" src="assets/img/logowhiteblue.png?h=14d85cae29f5340498d9e2ec0eb6a897"
                            width="200" style="width: 280px;">
                        <p class="text-center" style="color: rgb(255,255,255);font-size: 22px;">Hi , How arw you !</p>
                        <form class="text-start" id="form-login-1" action="" method="post">
                            <div class="mb-3"><label class="form-label" id="lbl-nombre" for="txt-nombre"
                                    style="color: rgb(255,255,255);">First Name</label><input class="form-control" name="fname"
                                    type="text" id="txt-nombre" required="" minlength="3" maxlength="50"
                                    style="background: rgb(255,255,255);" placeholder="first name"></div>
                            <div class="mb-3"><label class="form-label" id="lbl-email" for="txt-email"
                                    style="color: rgb(255,255,255);">Last Name</label><input class="form-control" name="lname"
                                    type="text" id="txt-email" inputmode="email" required="" minlength="3"
                                    maxlength="50" style="background: rgb(255,255,255);" placeholder="last name"></div>
                            <div class="mb-3"><label class="form-label" id="lbl-telefono" for="txt-telefono"
                                    style="color: rgb(255,255,255);">E-mail</label><input class="form-control" name="email"
                                    type="text" id="txt-telefono" required="" minlength="3" maxlength="30"
                                    inputmode="tel" style="background: rgb(255,255,255);"
                                    placeholder="example@gmail.com"></div>
                            <div class="mb-3"><label class="form-label" id="lbl-telefono-3" for="txt-telefono-3"
                                    style="color: rgb(255,255,255);">Mobile Number</label><input class="form-control" name="number"
                                    type="text" id="txt-telefono-3" required="" minlength="10" maxlength="10"
                                    inputmode="tel" style="background: rgb(255,255,255);" placeholder="07XXXXXXXX">
                            </div>
                            <div class="mb-3"><label class="form-label" id="lbl-telefono-1" for="txt-telefono-1"
                                    style="color: rgb(255,255,255);">Username</label><input class="form-control" name="username"
                                    type="text" id="txt-telefono-1" required="" minlength="3" maxlength="13"
                                    inputmode="tel" style="background: rgb(255,255,255);" placeholder="usernmae"></div>
                            <div class="mb-3"><label class="form-label" id="lbl-telefono-2" for="txt-telefono-2"
                                    style="color: rgb(255,255,255);">Password</label><input class="form-control" name="password"
                                    type="text" id="txt-telefono-2" required="" minlength="3" maxlength="25"
                                    inputmode="tel" style="background: rgb(255,255,255);" placeholder="password"></div>
                            <?php if (isset($_GET['done'])) {
                                $p = $_GET['done']; // "Invalid password"
                                echo '<p style="color:rgba(238, 255, 0, 1);">' . $p . '</p>';
                            }
                            ?>
                            <button class="btn btn-primary d-block mx-auto" id="btn-contacto" type="submit"
                                style="--bs-primary: #256db4;--bs-primary-rgb: 37,109,180;background: #2761cd;" name="signin">Sign
                                In</button>
                        </form>
                        <p style="color: rgb(255,255,255);">You already have an account ?<a href="#"
                                style="color: rgb(131,181,255);" data-bs-target="#modal-2" data-bs-toggle="modal">click
                                here</a></p>
                    </div><img class="img-fluid" width="2554" height="791"
                        src="assets/img/pngwing.com%20(3).png?h=d8d0b5b57dde38474b1878a0c16dba9c"
                        style="margin-top: -44px;">
                </div><!-- End: VentasPro Contact Form -->
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="assets/js/script.min.js?h=e2e934151fcc02da274eaadcd4e2503d"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (window.location.hash === "#modal-2") {
                var myModal = new bootstrap.Modal(document.getElementById('modal-2'));
                myModal.show();
            }
        });
    </script>


</body>

</html>