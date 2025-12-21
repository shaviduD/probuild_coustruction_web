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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $fname    = $_POST['fname'];
        $lname    = $_POST['lname'];
        $email    = $_POST['email'];
        $number   = $_POST['mobile'];
        $location = $_POST['location'];
        $date = $_POST['date'];
        $dis = $_POST['dis'];
        $mint = "admin";
        $sts = "pending";

        $stmt = $conn->prepare("INSERT INTO appointments (fname,lname,email,mobile,location,projectdate,projectdis,appointmentmint,status) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssss", $fname, $lname, $email, $number, $location, $date ,$dis, $mint, $sts);

        if ($stmt->execute()) {
            header("Location:../home/index.html#modal-submit");
                exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }

?>