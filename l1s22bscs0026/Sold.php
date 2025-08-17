<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "l1s22bscs0026";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT `pname`, `dateofpurchase`, `totalamount`, `duration` FROM `recordtable` WHERE `user_id` = '$user_id'";
$result = $conn->query($sql);

if (!$result) {
    die("Error fetching purchased properties: " . $conn->error);
}

$sql_sold = "SELECT `dateofpurchase`, `dateofsale`, `pname`, `totalsellingamount`, `remainingamount` FROM `soldrecordtable`";
$result_sold = $conn->query($sql_sold);

if (!$result_sold) {
    die("Error fetching sold properties: " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Records</title>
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

<div class="box box3">
    <form action="soldrecord.php" method="POST">
        <button id="files"> <p>Sold Record</p></button>
    </form>
</div>

<div class="main">
    <div class="records">
        <h2>Records</h2>
        <h3>Purchased Properties</h3>
        <table>
            <tr>
                <th>Name of Property</th>
                <th>Date of Purchase</th>
                <th>Total Amount Paid</th>
                <th>Total Duration</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['pname'] . "</td>";
                    echo "<td>" . $row['dateofpurchase'] . "</td>";
                    echo "<td>" . $row['totalamount'] . "</td>";
                    echo "<td>" . $row['duration'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No records found.</td></tr>";
            }
            ?>
        </table>

        <h3>Sold Properties</h3>
        <table>
            <tr>
                <th>Date of Purchase</th>
                <th>Date of Sale</th>
                <th>Name of Property</th>
                <th>Total Amount Received</th>
                <th>Remaining Amount</th>
            </tr>
            <?php
            if ($result_sold->num_rows > 0) {
                while ($row_sold = $result_sold->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row_sold['dateofpurchase'] . "</td>";
                    echo "<td>" . $row_sold['dateofsale'] . "</td>";
                    echo "<td>" . $row_sold['pname'] . "</td>";
                    echo "<td>" . $row_sold['totalsellingamount'] . "</td>";
                    echo "<td>" . $row_sold['remainingamount'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No records found.</td></tr>";
            }
            ?>
        </table>
    </div>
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
