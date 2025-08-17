<?php
session_start();

$showAlert = false;
$showError = false;
$remainingAmountVisible = false;

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "l1s22bscs0026";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nameofproperty'], $_POST['dateofsale'], $_POST['receivedamount'], $_POST['totalsellingamount'])) {
        $nameofproperty = $_POST['nameofproperty'];
        $dateofsale = $_POST['dateofsale'];
        $receivedamount = $_POST['receivedamount'];
        $totalsellingamount = $_POST['totalsellingamount'];

        $remainingamount = $totalsellingamount - $receivedamount;

        $sql_select_purchase_date = "SELECT dateofpurchase FROM recordtable WHERE pname='$nameofproperty' AND user_id='$user_id'";
        $result_purchase_date = mysqli_query($conn, $sql_select_purchase_date);

        if ($result_purchase_date) {
            if ($row = mysqli_fetch_assoc($result_purchase_date)) {
                $dateofpurchase = $row['dateofpurchase'];

                $sql_insert_sold = "INSERT INTO soldrecordtable (user_id, dateofpurchase, dateofsale, pname, totalsellingamount, recievedamount, remainingamount)
                                    VALUES ('$user_id', '$dateofpurchase', '$dateofsale', '$nameofproperty', '$totalsellingamount', '$receivedamount', '$remainingamount')";
                if (mysqli_query($conn, $sql_insert_sold)) {
                    $showAlert = true;

                    $sql_delete_property = "DELETE FROM recordtable WHERE pname = '$nameofproperty' AND user_id = '$user_id'";
                    if (mysqli_query($conn, $sql_delete_property)) {
                    } else {
                        $showError = "Error deleting property from recordtable: " . mysqli_error($conn);
                    }
                } else {
                    $showError = "Error inserting into soldrecordtable: " . mysqli_error($conn);
                }
            } else {
                $showError = "Selected property does not exist in your records.";
            }
        } else {
            $showError = "Error retrieving purchase date: " . mysqli_error($conn);
        }
    } else {
        $showError = "Please fill out all required fields.";
    }
}

$sql_select_properties = "SELECT pname FROM recordtable WHERE user_id = '$user_id'";
$result_properties = mysqli_query($conn, $sql_select_properties);

$purchased_properties = [];

if ($result_properties) {
    while ($row = mysqli_fetch_assoc($result_properties)) {
        $purchased_properties[] = $row['pname'];
    }
} else {
    $showError = "Error retrieving purchased properties: " . mysqli_error($conn);
}

$conn->close();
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
    echo '<div style="color: green; text-align: center;">Record Added Successfully!</div>';
}
if ($showError) {
    echo '<div style="color: red; text-align: center;">' . $showError . '</div>';
}
?>
<div class="recordpage">
    <form action="" method="POST">
        <div class="forms">
            <label for="nameofproperty">Select Property Name:</label>
            <select name="nameofproperty" id="nameofproperty" required>
                <?php
                foreach ($purchased_properties as $property) {
                    echo '<option value="' . $property . '">' . $property . '</option>';
                }
                ?>
            </select>
        </div>
        <div class="forms">
            <label for="dateofsale">Date of Sale</label>
            <input type="date" name="dateofsale" id="dateofsale" placeholder="Date of Sale" required>
        </div>
        <div class="forms">
            <label for="totalsellingamount">Total Selling Amount</label>
            <input type="text" name="totalsellingamount" id="totalsellingamount" placeholder="Total Selling Amount" required>
        </div>
        <div class="forms">
            <label for="receivedamount">Amount Received</label>
            <input type="text" name="receivedamount" id="receivedamount" placeholder="Amount Received" required>
        </div>
        <?php if ($remainingAmountVisible): ?>
        <div class="forms">
            <label for="remainingamount">Amount Remaining</label>
            <input type="text" name="remainingamount" id="remainingamount" placeholder="Amount Remaining">
        </div>
        <?php endif; ?>
        <div class="submit">
            <input type="submit" name="submit" value="Sold">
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
