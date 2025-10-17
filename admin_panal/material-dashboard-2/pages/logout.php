<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");

session_start();
unset($_SESSION['username']);
header('location:index.php');


?>



