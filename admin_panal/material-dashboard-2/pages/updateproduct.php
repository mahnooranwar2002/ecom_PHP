<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");
session_start();
if(!isset($_SESSION['name'])){
  header('location:error.php');
}
$id=$_GET['id'];

$name=$_GET['name'];

$price=$_GET['price'];



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body{
        background-color: rgb(17, 15, 15); 
    }
        .conatiner_box{
    margin-top: 50px;
    margin-left: 25%;
    width: 50%;
    height: 450px;
    /* border: 2px solid black;
    background-color: rgb(17, 15, 15); */
    border-radius: 25px;
 
    padding: 10px;
}
.conatiner_box h5{
    color: white;
    font-size: large;
    padding: 8px;
    text-align: center;
}
.conatiner_box  form{
    padding: 15px;
    width: 100%;

}
.conatiner_box  form label{
    color: white;
    padding: 5px;
    font-size: 1.2rem;
    width: 100%;
}
.conatiner_box  form label input{
    width: 100%;
    height: 50px;
    padding: 5px;
    margin: 5px;
    border-radius: 10px;
    border:  none;
    background-color: #F3F3F3;;
    border: 3px solid #7AB730;
}
.conatiner_box  form input[type="submit"]{
    width: 100%;
    padding: 10px;
    background-color: #7AB730;
    color: black;
    font-size: x-large;
    color: white;
    border-radius: 20px;
    border: none;
}
</style>
<body>
    <div class="conatiner_box">
        <form action="" autocomplete="off" method="post" enctype="multipart/form-data">
            <h5>UPDATE YOUR PRODUCT</h5>
            
<label >product name <input type="text" name="productname" id=""value="<?php echo $name?>" ></label>
<label >product price <input type="text" name="productprice" id="" value="<?php echo $price?>" ></label>
<label for="">Product picture <input type="file" name="img" id=""></label>
<input type="submit" value="Add product" name="addbtn">

</form>

</div>
</div>
<?php
if(isset($_POST['addbtn'])){
$product=$_POST['productname'];
$price=$_POST['productprice'];
$imgname=$_FILES['img']['name'];
$imgtmp=$_FILES['img']['tmp_name'];
$folder="images/".$imgname;
move_uploaded_file($imgtmp,$folder);
$query="UPDATE `tbl_products` SET `name`='$product',`price`='$price',`picture`='$folder' WHERE id =$id";
$result=mysqli_query($con,$query);
if($result ==true){
    echo "<script>
    window.location.href = 'tables.php';
</script>";
}
}




?>



 
</body>
</html>