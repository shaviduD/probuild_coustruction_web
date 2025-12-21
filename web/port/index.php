<?php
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

// Handle feedback form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedbtn'])) {
    // Sanitize inputs
    $name  = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $fb    = htmlspecialchars(trim($_POST['feedback']));
    $id    = (int)$_POST['projectid'];  //  unique project ID from hidden field

    // Prepare insert
    $stmt = $conn->prepare("INSERT INTO feedbacks (name, email, feedback, projectid) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $fb, $id);

    // Execute and check result
    if ($stmt->execute()) {

        $errorlog = "Feedback added successfully";
        header("Location: index.php?errorlog=" . urlencode($errorlog) . "#massage-1");
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>PROBuild-portfolio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/typicons/2.0.9/typicons.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css?h=385a8bc58f2ee21d9563a752f121557d">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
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
                            class="nav-link active" href="../home/index.php" style="color: #ffffff;">Home</a></li>
                    <li class="nav-item" data-bss-hover-animate="pulse" style="color: #ffffff;"><a class="nav-link"
                            href="../port/index.php" style="color: #ffffff;">Gallery</a></li>
                    <li class="nav-item" data-bss-hover-animate="pulse" style="color: #ffffff;"><a class="nav-link"
                            href="#about" style="color: #ffffff;">About</a></li>
                    <li class="nav-item" data-bss-hover-animate="pulse" style="color: #ffffff;"><a class="nav-link"
                            href="#contact" style="color: #ffffff;">Contact</a></li>
                    <li class="nav-item" data-bss-hover-animate="pulse" style="color: #ffffff;"><a class="nav-link"
                            href="#" style="color: #ffffff;" data-bs-target="#apm"
                            data-bs-toggle="modal">Appointments</a></li>
                </ul>
                <?php session_start(); // Always start the session first

                // Check if user is logged in
                if (!isset($_SESSION['username'])) {

                    echo <<<HTML
<button class="btn btn-primary" data-bss-hover-animate="pulse" type="button" onclick="window.location.href='../log/log.php#modal-2'"
        style="background: rgba(13,110,253,0);color: #ffffff;border-color: rgb(255,255,255);margin-left: auto;"
        >Log In</button>
HTML;
                } else {
                    echo <<<HTML
<div style="margin-left: auto; gap:10px;" class="d-flex">
    <h4>Hello, {$_SESSION['username']}</h4>
    <button class="btn btn-primary" data-bss-hover-animate="pulse" type="button"
            style="background: rgba(13,110,253,0); color: #ffffff; border-color: rgb(255,255,255);"
            data-bs-target="#modalout" data-bs-toggle="modal">Log Out</button>
</div>
HTML;
                }
                ?>
            </div>
        </div>
    </nav><!-- Start: Banner Heading Image -->
    <section class="py-4 py-xl-5" id="home"
        style="margin-top: -56px;background: url(&quot;assets/img/logimg.jpg?h=6bb90c8094564ef05e96470b0b94d2b4&quot;) top / cover no-repeat;">
        <!-- Start: Hero Banner -->
        <section class="py-4 py-xl-5">
            <div class="container h-100">
                <div class="row h-100">
                    <div
                        class="col-md-10 col-xl-8 text-center d-flex d-sm-flex d-md-flex justify-content-center align-items-center justify-content-md-start align-items-md-center justify-content-xl-center mx-auto">
                        <div>
                            <h2 class="text-uppercase fw-bold mb-3"
                                style="margin-top: 76px;color: rgb(255,255,255);font-weight: bold;font-size: 44px;">
                                Share your build experience</h2>
                            <p class="mb-4" style="text-align: left;color: rgb(255,255,255);">We use every submission to
                                refine our delivery playbook—feeding<br> updates into booking approvals, resource
                                planning, and the<br> dashboards promised in the SRS. Tell us what worked, what
                                needs<br> attention, and how we can improve the next project together.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- End: Hero Banner -->
        <div class="card"
            style="margin-right: 20%;margin-left: 20%;height: 20px;border-style: none;border-radius: 32px;background: rgba(255,255,255,0.45);">
        </div>
    </section><!-- End: Banner Heading Image -->
    <div class="swiper" id="swiper-1"
        style="margin-top: 47px;margin-right: 20%;margin-left: 20%;height: 465px;border-radius: 48px;border-width: 2px;border-style: none;"
        data-bss-swiper="{&quot;direction&quot;:&quot;horizontal&quot;,&quot;loop&quot;:true,&quot;autoplay&quot;:{&quot;delay&quot;:2000},&quot;keyboard&quot;:true,&quot;mousewheel&quot;:true,&quot;effect&quot;:&quot;slide&quot;,&quot;pagination&quot;:{&quot;el&quot;:&quot;.swiper-pagination&quot;,&quot;type&quot;:&quot;bullets&quot;},&quot;navigation&quot;:{&quot;nextEl&quot;:&quot;.swiper-button-next&quot;,&quot;prevEl&quot;:&quot;.swiper-button-prev&quot;}}">
        <div class="swiper-wrapper">
            <div class="swiper-slide"
                style="background: url(&quot;assets/img/building-new-concrete-houses.jpg?h=0bbbdf4208aab5fb98176049d3a5c1af&quot;) top / cover no-repeat;">
            </div>
            <div class="swiper-slide"
                style="background: url(&quot;assets/img/construction-2530759_1920.jpg?h=7fb0436448a78778128423fc2e10c21b&quot;) top / cover no-repeat;">
            </div>
            <div class="swiper-slide"
                style="background: url(&quot;assets/img/construction-tall-concrete-pylon-bridge-using-tower-crane.jpg?h=c42b911abbd581c780d6adbd20ed634c&quot;) top / cover no-repeat;">
            </div>
        </div>
        <div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="card-group" data-aos="fade-up"
        style="padding-top: 62px;margin: 10px;margin-right: 10%;margin-left: 10%;box-shadow: 0px 0px;margin-bottom: 35px;">
        <div class="card" data-bss-hover-animate="pulse"
            style="border-radius: 21px;margin-right: 15px;margin-left: 15px;border-style: none;box-shadow: 0px 8px 15px rgba(0,0,0,0.3);transition: ease;transform: perspective(0px);">
            <div class="card-body">
                <h2 class="card-title"
                    style="text-align: left;font-family: Alexandria, sans-serif;font-weight: bold;color: rgb(0,61,122);">
                    327</h2>
                <p class="card-text" style="font-weight: bold;text-align: left;">Feedback processed</p>
                <p>Tracked across residential,<br> commercial, and civic builds this<br> quarter.</p>
            </div>
        </div>
        <div class="card" data-bss-hover-animate="pulse"
            style="border-radius: 21px;margin-right: 15px;margin-left: 15px;border-style: none;box-shadow: 0px 8px 15px rgba(0,0,0,0.3);transition: ease;transform: perspective(0px);">
            <div class="card-body">
                <h2 class="card-title"
                    style="text-align: left;font-family: Alexandria, sans-serif;font-weight: bold;color: rgb(0,61,122);">
                    4.7</h2>
                <p class="card-text" style="font-weight: bold;text-align: left;">Average rating</p>
                <p>Derived from the mandatory post-<br> completion survey outlined in the<br> SRS.</p>
            </div>
        </div>
        <div class="card" data-bss-hover-animate="pulse"
            style="border-radius: 21px;margin-right: 15px;margin-left: 15px;border-style: none;box-shadow: 0px 8px 15px rgba(0,0,0,0.3);transition: ease;transform: perspective(0px);">
            <div class="card-body">
                <h2 class="card-title"
                    style="text-align: left;font-family: Alexandria, sans-serif;font-weight: bold;color: rgb(0,61,122);">
                    96%</h2>
                <p class="card-text" style="font-weight: bold;text-align: left;">Responses in 24h</p>
                <p>Queries acknowledged within the <br>SLA<br> window promised to clients</p>
            </div>
        </div>
    </div><!-- Start: Banner Heading -->
    <section class="py-4 py-xl-5" data-aos="fade-up">
        <div class="container">
            <h1 class="mt-0 mb-0 pb-0" id="about" style="color: rgb(0,0,0);text-align: center;font-weight: bold;"><span
                    style="color: rgb(74, 74, 74);">Completed Projects</span></h1>
            <p class="mb-4" style="text-align: center;margin-top: 1px;"><br>Explore a few of the spaces we delivered
                with collaborative planning, tight<br> quality control, and transparent reporting.<br><br></p>
        </div>
    </section><!-- End: Banner Heading -->
    <?php


    // Build conditional button first
    if (!isset($_SESSION['username'])) {

        $buttonHtml = <<<BTN
    <button class="btn btn-primary" type="button" data-bs-target="#mustlog" data-bs-toggle="modal"
            style="width: 184px;border-style: none;border-radius: 40px;margin-bottom: 20px;margin-top: 20px;margin-right: auto;margin-left: auto;padding: 14px 12px;">
        Can't submit
    </button>
BTN;
    } else {
        $buttonHtml = <<<BTN
    <button class="btn btn-primary" type="submit" name="feedbtn"
            style="width: 184px;border-style: none;border-radius: 40px;margin-bottom: 20px;margin-top: 20px;margin-right: auto;margin-left: auto;padding: 14px 12px;">
        Submit feedback
    </button>
BTN;
    }


    $sql = "SELECT id, title, location, image, discriptipn FROM image";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $id = (int)$row['id'];


            echo <<<HTML
<div class="card" style="background: rgba(255,255,255,0);border-radius: 31px;border-width: 3px;border-color: rgb(0,0,0);margin: 45px;margin-top: -31px;">
    <div class="card-body" style="border-style: none;">
        <div class="card" data-aos="fade-up" style="border-style: none;">
            <div class="card-body" style="border-style: none;margin-right: 15%;margin-left: 15%;">
                <img class="img-fluid" width="800" height="500" src="../../admin/php/{$row['image']}"
                     style="border-radius: 11px;max-width: 100%;margin-right: 5%;margin-left: 5%;" alt="cant load">
            </div>
        </div>

        <div class="card-group" data-aos="fade-up" style="margin-right: 15%;margin-left: 15%;border-style: none;">
            <div class="card"
                 style="background: #ffffff;border-radius: 35px;height: 476px;">
                <div class="card-body">
                    <h4 class="card-title"
                        style="color: rgba(0, 12, 53, 1);font-family: Alexandria, sans-serif;margin-left: 8px;margin-top: 20px;">
                        Let’s build<br> with
                    </h4>
                    <h4 class="card-title"
                        style="color: rgba(0, 12, 53, 1);font-family: Alexandria, sans-serif;margin-left: 8px;margin-top: 20px;">
                        PROBuild
                    </h4>
                    <p class="card-text" style="color: rgba(0, 31, 88, 1);margin-left: 9px;margin-top: 1px;">
                        <br>Schedule your strategy session<br>
                        Share project requirements, review timelines, and see a live demo of our construction<br>
                        management portal. We’ll respond within one business day.<br><br>
                    </p>
                    <button class="btn btn-primary" type="button"
                            style="margin-left: 11px;margin-top: 6px;background: rgb(0,42,103);border-style: none;border-radius: 22px;padding: 10px 12px;width: 126px;">
                        Call now
                    </button>
                    <button class="btn btn-primary" type="button"
                            style="margin-left: 15px;margin-top: 6px;background: rgb(255,255,255);color: rgb(0,31,59);font-weight: bold;border-style: none;border-radius: 22px;padding: 10px 12px;width: 126px;">
                        Send mail
                    </button>
                </div>
            </div>

            <div class="card" style="border-width: 2px;margin-right: 2%;margin-left: 2%;">
                <div class="card-body" style="border-style: none;">
                    <h4 class="card-title">{$row['title']}</h4>
                    <h5 class="card-title">{$row['location']}</h5>
                    <p class="card-text">{$row['discriptipn']}</p>
                

<button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modal-{$id}" style="background: rgb(39,97,205);">
                                Add Feedback
                            </button>
</div>


                </div>
            </div>
        </div>
    </div>
</div>            
              
        <!-- Modal for this project -->
        <div class="modal fade" id="modal-{$id}" tabindex="-1" style="filter: blur(0px);backdrop-filter: blur(10px) brightness(79%);-webkit-backdrop-filter: blur(10px) brightness(79%);">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <form method="post" action="">
                <h1 style="font-size: 30px;margin-left: 31px;margin-top: 25px;margin-bottom: 31px;color: rgb(0,45,91);font-family: Alata, sans-serif;font-weight: bold;">
                  Submit new feedback
                </h1>
                <div class="card" style="border-style: none;">
                  <div class="card-body" style="margin-left: 40px;background: linear-gradient(94deg, #bbeaff, #467dd0);border-radius: 18px;margin-right: 40px;margin-bottom: 40px;border-style: none;">
                    <span><i class="typcn typcn-edit" style="font-size: 21px;"></i>&nbsp;&nbsp;Completed works
                      must log feedback within 24 hours of handover reference your appointment ID so we can
                      track changes in the admin dashboard.</span>
                  </div>
                </div>
                <input type="hidden" name="projectid" value="{$id}">
                <div class="card-group" style="border-style: none;">
                  <div class="card" style="border-style: none;">
                    <div class="card-body" style="border-style: none;">
                      <label class="form-label" style="font-weight: bold;margin-left: 15px;">Name</label>
                      <input class="form-control" type="text" placeholder="firstname" name="name"
                             style="border-width: 2px;margin-left: auto;margin-right: auto;border-radius: 11px;" required>
                    </div>
                  </div>
                  <div class="card" style="border-style: none;">
                    <div class="card-body" style="border-style: none;">
                      <label class="form-label" style="font-weight: bold;margin-left: 15px;"><strong>Email Address&nbsp;</strong></label>
                      <input class="form-control" type="email" name="email" placeholder="example@gmail.com"
                             style="border-width: 2px;margin-left: auto;margin-right: auto;border-radius: 11px;" required>
                    </div>
                  </div>
                </div>
                <div class="card" style="border-style: none;">
                  <div class="card-body" style="border-style: none;">
                    <label class="form-label" style="font-weight: bold;margin-left: 15px;">Your Feedback Here</label>
                    <textarea class="form-control" name="feedback"
                              style="height: 100px;border-width: 2px;margin-right: auto;margin-left: auto;border-radius: 11px;"
                              placeholder="Share your feedback" required></textarea>
                  </div>
                  
                  {$buttonHtml}
                </div>
              </form>
HTML;

            // Show feedbacks for this project
            $fb_sql = "SELECT Name, email, feedback FROM feedbacks WHERE projectid = ?";
            $fb_stmt = $conn->prepare($fb_sql);
            $fb_stmt->bind_param("i", $id);
            $fb_stmt->execute();
            $fb_result = $fb_stmt->get_result();

            if ($fb_result->num_rows > 0) {
                echo '<div class="card mt-3" style="margin:20px;">';
                echo '<div class="card-body">';
                echo '<h5 class="card-title">all Feedbacks</h5>';
                echo '<ul class="list-group list-group-flush">';
                while ($fb_row = $fb_result->fetch_assoc()) {
                    echo '<li class="list-group-item">';
                    echo '<strong>' . htmlspecialchars($fb_row['Name']) . '</strong> ';
                    echo '(' . htmlspecialchars($fb_row['email']) . ')<br>';
                    echo htmlspecialchars($fb_row['feedback']);
                    echo '</li>';
                }
                echo '</ul>';
                echo '</div>';
                echo '</div>';
            } else {
                echo '<div class="card mt-3" style="margin:20px;"><div class="card-body"><p>No feedback yet for this project.</p></div></div>';
            }
            $fb_stmt->close();

            echo <<<HTML
            </div>
          </div>
        </div>
HTML;
        }
    }
    ?>
    <section class="py-4 py-xl-5" data-aos="fade-up">
        <div class="container">
            <h1 id="contact" style="text-align: center;font-weight: bold;margin-top: 23px;margin-bottom: 6px;">Contact
            </h1>
        </div>
    </section><!-- End: Banner Heading -->
    <div class="card-group" data-aos="fade-up" style="margin-right: 10%;margin-left: 10%;border-style: none;">
        <div class="card"
            style="background: #001f3b;border-top-left-radius: 35px;border-top-right-radius: 35px;border-bottom-right-radius: 35px;border-bottom-left-radius: 35px;height: 476px;">
            <div class="card-body">
                <h4 class="card-title"
                    style="color: rgb(255,255,255);font-family: Alexandria, sans-serif;margin-left: 8px;margin-top: 20px;">
                    <br> Let’s build<br> with<br><br>
                </h4><img
                    src="assets/img/logowhiteblue.png?h=14d85cae29f5340498d9e2ec0eb6a897" width="241" height="62"
                    style="margin-top: -23px;">
                <p class="card-text" style="color: rgb(255,255,255);margin-left: 9px;margin-top: 1px;"><br>Schedule your
                    strategy session<br> Share project requirements, review timelines, and see a live demo of our
                    construction<br> management portal. We’ll respond within one business day.<br><br></p><button
                    class="btn btn-primary" type="button"
                    style="margin-left: 11px;margin-top: 6px;background: rgb(0,42,103);border-style: none;border-radius: 22px;padding: 10px 12px;width: 126px;">Call
                    now</button><button class="btn btn-primary" type="button"
                    style="margin-right: 0px;margin-left: 15px;margin-top: 6px;background: rgb(255,255,255);color: rgb(0,31,59);font-weight: bold;border-style: none;border-radius: 22px;padding: 10px 12px;width: 126px;">Send
                    mail</button>
            </div>
        </div>
        <div class="card" style="border-style: none;">
            <div class="card-body" style="border-style: none;border-color: rgba(33,37,41,0);border-radius: -85px;">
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
    <div class="modal fade" role="dialog" tabindex="-1" id="apm">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Appointments From Home Page</h4><button class="btn-close" type="button"
                        aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>You auto redirect to our home page and book adornments from hear</p>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button"
                        data-bs-dismiss="modal">Later</button><a href="../home/index.php"><button class="btn btn-primary" type="button">Now</button></a>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" role="dialog" tabindex="-1" data-aos="fade-up" id="mustlog"
        style="backdrop-filter: blur(4px);-webkit-backdrop-filter: blur(4px);">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">You must loggin to feedback us</h4><button class="btn-close" type="button"
                        aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>You auto redirect to home page and then you can login</p>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button"
                        data-bs-dismiss="modal">Later</button><button class="btn btn-primary" type="button"
                        data-bs-target="#modal-2" data-bs-toggle="modal"><a href="../log/log.php#modal-2" class="a">Now</a></button></div>
            </div>
        </div>
    </div>

    <div class="card">
        <!-- card content -->

    </div>
    <div class="modal fade" role="dialog" tabindex="-1" data-aos="fade-up" id="modalout"
        style="backdrop-filter: blur(4px);-webkit-backdrop-filter: blur(4px);">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Are you sure to log out</h4><button class="btn-close" type="button"
                        aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>You auto redirect to home page</p>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button"
                        data-bs-dismiss="modal">No</button><button class="btn btn-primary" type="button"
                        data-bs-target="#modal-2" data-bs-toggle="modal"><a href="../log/log.php" class="a">Yes</a></button></div>
            </div>
        </div>
    </div>
    <!-- Modal for this project -->
    <div class="modal fade" role="dialog" tabindex="-1" id="massage-1"
        style="backdrop-filter: blur(4px);-webkit-backdrop-filter: blur(4px);">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Thnk you to feedback US.</h4>
                </div>
                <div class="modal-body">
                    <?php if (isset($_GET['errorlog'])) {
                        $p = $_GET['errorlog']; // "Invalid password"
                        echo '<p style="color:rgba(255, 75, 75, 1);">' . $p . '</p>';
                    }
                    ?>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button"
                        data-bs-dismiss="modal">Close</button><button class="btn btn-primary" type="button"
                        data-bs-target="#modal-2" data-bs-toggle="modal">Log In</button></div>
            </div>
        </div>
    </div>


    <div class="modal fade" role="dialog" tabindex="-1" id="modal-{$id}" data-bs-toggle="modal-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="card-group" data-aos="fade-up"
                    style="margin-right: 15%;margin-left: 15%;border-style: none;"></div>
                <div class="card">
                    <div class="card"
                        style="border-width: 2px;margin-right: 2%;margin-left: 2%;margin-top: 20px;margin-bottom: 20px;">
                        <div class="card-body" style="border-style: none;">
                            <div>
                                <h5 style="display: inline-flex;margin-right: 2%;">Title</h5>
                                <h6 style="display: inline-flex;margin-right: 2%;">email</h6>
                            </div>
                            <h6>Time</h6>
                            <h6 style="font-weight: bold;font-style: italic;margin-left: 8%;">Project Name</h6>
                            <p class="card-text" style="margin-left: 10%;">Nullam id dolor id nibh ultricies vehicula ut
                                id elit. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non
                                mi porta gravida at eget metus.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    session_unset();
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assets/js/script.min.js?h=7ca468e36b5ff83a682a37e57a8b8fc4"></script>
</body>

</html>