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
	<link rel="stylesheet" href="assets/css/styles.min.css?h=94611b6c64ad3e3df6961944d7e11688">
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
					<li class="nav-item"><a class="nav-link active" href="index.php"><i
								class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
					<li class="nav-item"><a class="nav-link" href="appoinments.php"><i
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
					<div class="d-sm-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
						<h3 class="text-dark mb-0" style="font-weight: bold;">Dashboard</h3><a
							class="btn btn-sm d-none d-sm-inline-block" role="button" data-bss-hover-animate="pulse"
							href="#" style="color: rgb(255,255,255);background: #00255c;border-radius: 11px;"><i
								class="fas fa-download fa-sm text-white-50"></i>&nbsp;Generate Report</a>
					</div>
					<div class="row">
						<div class="col-md-6 col-xl-3 mb-4" data-aos="fade-up">
							<div class="card shadow py-2 border-left-primary" data-bss-hover-animate="bounce">
								<div class="card-body">
									<div class="row g-0 align-items-center">
										<div class="col me-2">
											<div class="text-uppercase text-primary mb-1 fw-bold text-xs"><span>Total
													Users</span></div>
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
						<div class="col-md-6 col-xl-3 mb-4" data-aos="fade-up">
							<div class="card shadow py-2 border-left-success" data-bss-hover-animate="bounce">
								<div class="card-body">
									<div class="row g-0 align-items-center">
										<div class="col me-2">
											<div class="text-uppercase text-success mb-1 fw-bold text-xs"><span>total
													feedbacks</span></div>
											<div class="text-dark mb-0 fw-bold h5"><span><?php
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
										<div class="col-auto"><i class="fas fa-comments"
												style="color: rgb(0,15,109);font-size: 45px;"></i></div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6 col-xl-3 mb-4" data-aos="fade-up">
							<div class="card shadow py-2 border-left-info" data-bss-hover-animate="bounce">
								<div class="card-body">
									<div class="row g-0 align-items-center">
										<div class="col me-2">
											<div class="text-uppercase text-info mb-1 fw-bold text-xs"><span>completed
													projects</span></div>
											<div class="row g-0 align-items-center">
												<div class="col-auto">
													<div class="text-dark me-3 mb-0 fw-bold h5"><span><?php
																										// Query to count feedbacks
																										$sqlfeed = "SELECT COUNT(*) AS total FROM image";
																										$resultfeed = $conn->query($sqlfeed);

																										if ($resultfeed) {
																											$row = $resultfeed->fetch_assoc();   // fetch result as associative array
																											echo $row['total'];                  // print the count value
																										} else {
																											echo "Query failed: " . $conn->error;
																										}
																										?></span></div>
												</div>
												<div class="col">
													<div class="progress progress-sm">
														<div class="progress-bar bg-info" aria-valuenow="50"
															aria-valuemin="0" aria-valuemax="100" style="width: 50%;">
															<span class="visually-hidden">50%</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-auto"><i class="fas fa-check-double"
												style="color: rgb(0,15,109);font-size: 45px;"></i></div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6 col-xl-3 mb-4" data-aos="fade-up">
							<div class="card shadow py-2 border-left-warning" data-bss-hover-animate="bounce">
								<div class="card-body">
									<div class="row g-0 align-items-center">
										<div class="col me-2">
											<div class="text-uppercase text-warning mb-1 fw-bold text-xs"><span
													style="color: rgb(133,96,0);">New appoinments</span></div>
											<div class="text-dark mb-0 fw-bold h5"><span><?php
																							// Query to count feedbacks
																							$sqlfeed = "SELECT COUNT(appointmentiD) AS total FROM appointments WHERE status = 'pending'";
																							$resultfeed = $conn->query($sqlfeed);

																							if ($resultfeed) {
																								$row = $resultfeed->fetch_assoc();   // fetch result as associative array
																								echo $row['total'];                  // print the count value
																							} else {
																								echo "Query failed: " . $conn->error;
																							}
																							?></span></div>
										</div>
										<div class="col-auto"><i class="fa fa-newspaper-o"
												style="color: rgb(0,15,109);font-size: 45px;"></i></div>
									</div>
								</div>
							</div>
						</div>
					</div><!-- Start: Chart -->
					<div class="row">
						<div class="col-lg-7 col-xl-8" data-aos="fade-up">
							<div class="card shadow mb-4">
								<div class="card-header d-flex justify-content-between align-items-center">
									<h6 class="text-primary m-0 fw-bold">Appointments Overview</h6>

								</div>
								<div class="card-body">
									<div class="card shadow mb-4">
										<div class="card-header py-3">
											<h6 class="text-primary m-0 fw-bold">Summery</h6>
										</div>
										<div class="card-body">
											<h4 class="small fw-bold">All Appointments<span
													class="float-end">100%</span></h4>
											<div class="progress mb-4">
												<div class="progress-bar bg-dark" aria-valuenow="100" aria-valuemin="0"
													aria-valuemax="<?php
																	// Query to count feedbacks
																	$sqlfeed = "SELECT COUNT(*) AS total FROM appointments";
																	$resultfeed = $conn->query($sqlfeed);

																	if ($resultfeed) {
																		$row = $resultfeed->fetch_assoc();   // fetch result as associative array
																		echo $row['total'];                  // print the count value
																	} else {
																		echo "Query failed: " . $conn->error;
																	}
																	?>" style="width: 100%;"><span
														class="visually-hidden">100%</span></div>
											</div>
											<?php
											// Pending appointments
											$sqlPending = "SELECT COUNT(*) AS pending FROM appointments WHERE status = 'pending'";
											$resultPending = $conn->query($sqlPending);
											$pending = 0;
											if ($resultPending) {
												$row = $resultPending->fetch_assoc();
												$pending = $row['pending'];
											}

											// Total appointments
											$sqlTotal = "SELECT COUNT(*) AS total FROM appointments";
											$resultTotal = $conn->query($sqlTotal);
											$total = 0;
											if ($resultTotal) {
												$row = $resultTotal->fetch_assoc();
												$total = $row['total'];
											}

											// Calculate percentage
											$percentage = $total > 0 ? round(($pending / $total) * 100) : 0;
											?>

											<h4 class="small fw-bold">
												New Appointments
												<span class="float-end"><?php echo $percentage; ?>%</span>
											</h4>
											<div class="progress mb-4">
												<div class="progress-bar bg-primary"
													role="progressbar"
													aria-valuenow="<?php echo $percentage; ?>"
													aria-valuemin="0"
													aria-valuemax="100"
													style="width: <?php echo $percentage; ?>%;">
													<span class="visually-hidden"><?php echo $percentage; ?>%</span>
												</div>
											</div>

											<?php
											// Accepted appointments
											$sqlAccepted = "SELECT COUNT(*) AS accepted FROM appointments WHERE status = 'Accepted'";
											$resultAccepted = $conn->query($sqlAccepted);
											$accepted = 0;
											if ($resultAccepted) {
												$row = $resultAccepted->fetch_assoc();
												$accepted = $row['accepted'];
											}

											// Total appointments
											$sqlTotal = "SELECT COUNT(*) AS total FROM appointments";
											$resultTotal = $conn->query($sqlTotal);
											$total = 0;
											if ($resultTotal) {
												$row = $resultTotal->fetch_assoc();
												$total = $row['total'];
											}

											// Calculate percentage
											$percentage = $total > 0 ? round(($accepted / $total) * 100) : 0;
											?>
											<h4 class="small fw-bold">Accepted Appontments<span
													class="float-end"><span><?php echo $percentage; ?>%</span></span></h4>
											<div class="progress mb-4">
												<div class="progress-bar bg-warning"
													role="progressbar"
													aria-valuenow="<?php echo $percentage; ?>"
													aria-valuemin="0"
													aria-valuemax="100"
													style="width: <?php echo $percentage; ?>%;">
													<span class="visually-hidden"><?php echo $percentage; ?>%</span>
												</div>
											</div>

											<?php
											// Rejected appointments
											$sqlRejected = "SELECT COUNT(*) AS rejected FROM appointments WHERE status = 'Rejected'";
											$resultRejected = $conn->query($sqlRejected);
											$rejected = 0;
											if ($resultRejected) {
												$row = $resultRejected->fetch_assoc();
												$rejected = $row['rejected'];
											}

											// Total appointments
											$sqlTotal = "SELECT COUNT(*) AS total FROM appointments";
											$resultTotal = $conn->query($sqlTotal);
											$total = 0;
											if ($resultTotal) {
												$row = $resultTotal->fetch_assoc();
												$total = $row['total'];
											}

											// Calculate percentage
											$percentage = $total > 0 ? round(($rejected / $total) * 100) : 0;
											?>
											<h4 class="small fw-bold">Rejected Appointments<span
													class="float-end"><span><?php echo $percentage; ?>%</span></span></h4>
											<div class="progress mb-4">
												<div class="progress-bar bg-danger"
													role="progressbar"
													aria-valuenow="<?php echo $percentage; ?>"
													aria-valuemin="0"
													aria-valuemax="100"
													style="width: <?php echo $percentage; ?>%;">
													<span class="visually-hidden"><?php echo $percentage; ?>%</span>
												</div>

											</div>

											<hr>

											<?php
											// Accepted appointments
											$sqlAccepted = "SELECT COUNT(*) AS accepted FROM appointments WHERE status = 'Accepted'";
											$resultAccepted = $conn->query($sqlAccepted);
											$accepted = 0;
											if ($resultAccepted) {
												$row = $resultAccepted->fetch_assoc();
												$accepted = $row['accepted'];
											}

											// Total appointments
											$sqlTotal = "SELECT COUNT(*) AS total FROM appointments";
											$resultTotal = $conn->query($sqlTotal);
											$total = 0;
											if ($resultTotal) {
												$row = $resultTotal->fetch_assoc();
												$total = $row['total'];
											}

											// Calculate percentage
											$percentage = $total > 0 ? round(($accepted / $total) * 100) : 0;
											?>
											<h4 class="small fw-bold">Completed appointments compare with projects<span
													class="float-end"><span><?php echo $percentage; ?>%</span></span></h4>
											<div class="progress mb-4">
												<div class="progress-bar bg-success"
													role="progressbar"
													aria-valuenow="<?php echo $percentage; ?>"
													aria-valuemin="0"
													aria-valuemax="100"
													style="width: <?php echo $percentage; ?>%;">
													<span class="visually-hidden"><?php echo $percentage; ?>%</span>
												</div>
											</div>

										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-5 col-xl-4" data-aos="fade-up">
							<div class="card shadow mb-4">
								<div class="card-header d-flex justify-content-between align-items-center">
									<h6 class="text-primary m-0 fw-bold">Projects Overview</h6>
								</div>
								<div class="card-body">
									<div class="chart-area"><canvas
											data-bss-chart="{&quot;type&quot;:&quot;pie&quot;,&quot;data&quot;:{&quot;labels&quot;:[&quot; pending&quot;,&quot;rejected&quot;,&quot;complet&quot;],&quot;datasets&quot;:[{&quot;label&quot;:&quot;&quot;,&quot;backgroundColor&quot;:[&quot;#4e73df&quot;,&quot;#1cc88a&quot;,&quot;#36b9cc&quot;],&quot;borderColor&quot;:[&quot;#ffffff&quot;,&quot;#ffffff&quot;,&quot;#ffffff&quot;],&quot;data&quot;:[&quot;<?php
																																																																																																																	// Query to count feedbacks
																																																																																																																	$sqlfeed = "SELECT COUNT(*) AS total FROM appointments WHERE status = 'pending'";
																																																																																																																	$resultfeed = $conn->query($sqlfeed);

																																																																																																																	if ($resultfeed) {
																																																																																																																		$row = $resultfeed->fetch_assoc();   // fetch result as associative array
																																																																																																																		echo $row['total'];                  // print the count value
																																																																																																																	} else {
																																																																																																																		echo "Query failed: " . $conn->error;
																																																																																																																	}
																																																																																																																	?>&quot;,&quot;<?php
																												// Query to count feedbacks
																												$sqlfeed = "SELECT COUNT(*) AS total FROM appointments WHERE status = 'Accepted'";
																												$resultfeed = $conn->query($sqlfeed);

																												if ($resultfeed) {
																													$row = $resultfeed->fetch_assoc();   // fetch result as associative array
																													echo $row['total'];                  // print the count value
																												} else {
																													echo "Query failed: " . $conn->error;
																												}
																												?>&quot;,&quot;<?php
																												// Query to count feedbacks
																												$sqlfeed = "SELECT COUNT(*) AS total FROM appointments image";
																												$resultfeed = $conn->query($sqlfeed);

																												if ($resultfeed) {
																													$row = $resultfeed->fetch_assoc();   // fetch result as associative array
																													echo $row['total'];                  // print the count value
																												} else {
																													echo "Query failed: " . $conn->error;
																												}
																												?>&quot;]}]},&quot;options&quot;:{&quot;maintainAspectRatio&quot;:false,&quot;legend&quot;:{&quot;display&quot;:false,&quot;labels&quot;:{&quot;fontStyle&quot;:&quot;normal&quot;}},&quot;title&quot;:{&quot;fontStyle&quot;:&quot;normal&quot;}}}"></canvas>
									</div>
									<div class="text-center mt-4 small"><span class="me-2"><i
												class="fas fa-circle text-primary"></i>&nbsp;Pending projects</span><span
											class="me-2"><i
												class="fas fa-circle text-success"></i>&nbsp;Rejected project</span><span
											class="me-2"><i class="fas fa-circle text-info"></i>Completed project</span></div>
								</div>
							</div>
						</div>
					</div><!-- End: Chart -->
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
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>
	<script src="assets/js/script.min.js?h=6dffc0b825674b4bf0dca208f8a522f4"></script>
</body>

</html>