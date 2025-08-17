<?php
$login = false;
$showError = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'partials/_databaseconnect.php';
    if(isset($_POST["submit"])) { 
        $username = $_POST["username"];
        $password = $_POST["password"];

        $sql = "SELECT id, username FROM `t2` WHERE username='$username' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        $num = mysqli_num_rows($result);
        if ($num == 1) {
            $row = mysqli_fetch_assoc($result);
            $login = true;
            session_start();
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['user_id'] = $row['id']; 
            header("location: page3.php");
            exit();
        } else {
            $showError = "Invalid Credentials";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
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
        <div class="page2forms">
            <?php if ($showError) { ?>
                <div style="color: red;"><?php echo $showError; ?></div>
            <?php } ?>
            <form action="" method="POST">
                <div class="forms f1 ff">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Enter Username" required>
                </div>
                <div class="forms f2 ff">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="xxxxxxxx" required>
                </div>
                <div class="submit f3">
                    <input type="submit" value="Log In" name="submit">
                </div>
            </form>
            <div class="f4">
                <form action="signup.php" method="POST">
                    <button id="signBtn">SignUp</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
