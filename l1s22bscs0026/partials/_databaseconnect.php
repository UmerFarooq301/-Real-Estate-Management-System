<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "l1s22bscs0026";

$conn = mysqli_connect($server,$username,$password,$dbname);

if($conn)
{
    // echo "Success";
}
else
{
    echo "Unsuccessful";
}
?>