<?php
$showAlert = false;
$showError = false;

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
        $name = $_POST['name'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $phonenumber = $_POST['phonenumber'];
        $password = $_POST['password'];
        $confirmpassword = $_POST['confirmpassword']; 

        $existsql = "SELECT `username`, `email`, `phonenumber` FROM `t2` WHERE `username` = '$username' or `email` = '$email' or `phonenumber` = '$phonenumber'";
        $result = mysqli_query($conn, $existsql);
        $numExistRows = mysqli_num_rows($result);
        
        if ($numExistRows > 0) {
            $showError = "Username/Email/Phone Number Already Exists";
        } 
        else
         {
            if ($password == $confirmpassword) {
                $sql = "INSERT INTO t2 (name, username, email, phonenumber, password) VALUES ('$name', '$username', '$email', '$phonenumber', '$password')";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    $showAlert = true;
                } else {
                    $showError = "Data insertion failed. Please try again.";
                }
            } else {
                $showError = "Passwords do not match";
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
    <title>sign up</title>
    <link rel="stylesheet" href="2.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Martel+Sans:wght@200;300;400;600;700;800;900&family=Press+Start+2P&family=Sevillana&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main">
        <div class="backgroundimage"></div>
        <div class="logoimage">
            <img src="logo.png" alt="logo image">
        </div>
        <div class="but">
            <div class="page3forms">
                <?php
                if ($showAlert) {
                    echo '<div style="color: green;">Sign Up Successful!</div>';
                }
                if ($showError) {
                    echo '<div style="color: red;">' . $showError . '</div>';
                }
                ?>
                <form action="signup.php" method="POST">
                    <div class="forms p3f1 f4 p3forms">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" placeholder="Enter your Name">
                    </div>
                    <div class="forms p3f2 f1 p3forms">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" placeholder="Enter Username" required>
                    </div>
                    <div class="forms p3f3 f1 p3forms">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="XYZ@gmail.com" required>
                    </div>
                    <div class="forms p3f4 f2 p3forms">
                        <label for="phonenumber">Phone Number</label>
                        <input type="text" name="phonenumber" id="phonenumber" placeholder="+92-1231232112" required>
                    </div>
                    <div class="forms p3f5 f2 p3forms">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" placeholder="xxxxxxxx" required>
                    </div>
                    <div class="forms p3f5 f2 p3forms">
                        <label for="confirmpassword">Confirm Password</label>
                        <input type="password" name="confirmpassword" id="confirmpassword" placeholder="xxxxxxxx" required>
                    </div>
                    <div class="submit p3f6 f3">
                        <input type="submit" name="submit" value="SignUp">
                    </div>
                </form>
                <div class="f4  f9">
                <form action="login.php" method="POST">
                    <button id="loginBtn">Log In</button>
                </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
