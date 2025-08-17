<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstraHaven</title>
    <link rel="stylesheet" href="3.css">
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
    
    
        <div class="image"></div>
        <div class="text">
            <h2>
                What We Offer!
            </h2>
        </div>
        <div class="main">
        <div class="box box1">
        <form action="purchased.php" method="POST">
                <button id="purchased"><p>Purchased Properties</p></button>
         </form>
        </div>
        <div class="box box2">
        <form action="Sold.php" method="POST">
                <button id="sold"><p>Sold Properties</p></button>
         </form>
        </div>
        <div class="box box3">
        <form action="files.php" method="POST">
                <button id="files"> <p>Purchased Files</p></button>
         </form>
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
