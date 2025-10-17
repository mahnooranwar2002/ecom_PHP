<?php
include('connect.php');
session_start();
$id=$_GET['id'];
$SELECT="SELECT * FROM tbl_userdetails WHERE id= $id";
$result=mysqli_query($con,$SELECT);

                   


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box;
            padding: 0%;
            margin: 0%;
        }
        .main{
            width: 100%;
            height: 100vh;
            background-color: lightgray;
            position: relative;
        }
.boxx{
    width: 50%;
    height: 45vh;
    background-color: white;
    box-shadow: inset 8px 8px 5px rgba(0, 0, 0, 0.777), 7px 7px 5px black;
    position: absolute;
    top: 200px;
    left: 25%;
    border-radius: 5px 50px 5px;
    padding: 45px;
    text-align:center;
}.boxx h3,h4,h5{
    margin-top: 15px;
    margin-bottom: 5px;
    
}
.boxx h5{
    margin-bottom: 30px;
}
.btn{
    background-color: #7AB730;
    color: white;
    margin-top: 30px;
    padding: 10px;
    width: 100%;
    text-decoration: none;
    border-radius: 15px;



}

    </style>
</head>

<body>
    <?php
    foreach($result as $data){
    }?>
    <div class="main">
        <div class="boxx">
            <h3>YOUR ORDER DETAILS </h3>
           <h3>ORDER ID :<?php echo "$data[id]"; ?></h3>
           <h3>NAME :<?php echo "$data[username]"; ?></h3>
           <h3>EMAIL :<?php echo "$data[email]"; ?></h3>
            <h4>PRODUCT DEATILS</h4>
            <h5><?php
        echo"$data[productsdetails]";
            ?></h5>
            <a href="product.php" class="btn">More shoping</a>
        </div>

    </div>
</body>

</html>