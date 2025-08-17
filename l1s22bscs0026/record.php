<?php

$showAlert = false;
$showError = false;
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if (isset($_SESSION['user_id'])) {
    $userid = $_SESSION['user_id'];
} else {
    $userid = null;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "l1s22bscs0026";

    $conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_POST['submit'])) {
        $nameofproperty = $_POST['nameofproperty'];
        $dateofpurchase = $_POST['dateofpurchase'];
        $totalamount = $_POST['totalamount'];
        $duration = $_POST['duration'];

        $existsql = "SELECT `pname`, `dateofpurchase`, `totalamount`, `duration` FROM `recordtable` WHERE (`pname`='$nameofproperty' OR `dateofpurchase`='$dateofpurchase' OR `totalamount`='$totalamount' OR `duration`='$duration') AND `user_id`='$userid'";
        $result = mysqli_query($conn, $existsql);

        if (!$result) {
            $showError = "Query execution error: " . mysqli_error($conn);
        } else {
            $numExistRows = mysqli_num_rows($result);

            if ($numExistRows > 0) {
                $showError = "Property already exists.";
            } else {
                $sql = "INSERT INTO `recordtable` (`pname`, `dateofpurchase`, `totalamount`, `duration`, `user_id`) VALUES ('$nameofproperty', '$dateofpurchase', '$totalamount', '$duration', '$userid')";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    $showAlert = true;
                } else {
                    $showError = "Data insertion failed. Please try again.";
                }
            }
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchased properties</title>
    <link rel="stylesheet" href="4.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Martel+Sans:wght@200;300;400;600;700;800;900&family=Press+Start+2P&family=Sevillana&display=swap" rel="stylesheet">
</head>
<body>
<div class="Header">
    <div class="logoimage">
        <img src="logo.png" alt="logo image" width="100px">
    </div>
    <div class="navbar">
        <ul>
            <li><a href="page3.php">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">Properties</a></li>
            <li><a href="#">Agent</a></li>
        </ul>
        <div>
            <input type="search" name="search" placeholder="Search...">
        </div>
        <div class="searchicon">
            <form action="" method="POST">
                <button class="searchbutton">
                    <img src="searchicon.png" alt="search icon">
                </button>
            </form>
        </div>
    </div>
</div>

<?php
if ($showAlert) {
    echo '<div style="color: green;">Record added successfully!</div>';
}
if ($showError) {
    echo '<div style="color: red;">' . $showError . '</div>';
}
?>

<div class="recordpage">
    <form action="" method="POST">
        <div class="forms">
            <label for="nameofproperty">Name of Property</label>
            <input type="text" name="nameofproperty" id="nameofproperty" placeholder="Enter Name of Property">
        </div>
        <div class="forms">
            <label for="dateofpurchase">Date of Purchase</label>
            <input type="date" name="dateofpurchase" id="dateofpurchase" required>
        </div>
        <div class="forms">
            <label for="totalamount">Total Amount paid</label>
            <input type="text" name="totalamount" id="totalamount" placeholder="Total Amount" required>
        </div>
        <div class="forms">
            <label for="duration">Total Duration</label>
            <input type="date" name="duration" id="duration"  required>
        </div>
        <div class="submit">
            <input type="submit" name="submit" value="Add Record">
        </div>
    </form>
</div>

<div class="line"></div>
    
    <div class="foorter">
        <div class="footer-section">
            <h2>About Astra Heaven</h2>
            <p>Astra Heaven Real Estate is dedicated to providing the best property solutions for our clients. With a vast portfolio of properties and a team of experienced professionals, we ensure that your real estate journey is smooth and successful.</p>
        </div>

        <div class="footer-section">
            <h2>Contact Us</h2>
            <ul>
                <li>Phone: +1 234 567 890</li>
                <li>Email: info@astraheaven.com</li>
                <li>Address: 1234 Real Estate Blvd, Cityville, ST 56789</li>
            </ul>
        </div>
    </div>

</body>
</html>
