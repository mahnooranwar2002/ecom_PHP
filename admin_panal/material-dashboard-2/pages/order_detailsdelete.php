<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");
session_start();
if(!isset($_SESSION['name'])){
  header('location:error.php');
}
$id=$_GET['id'];
$delete_sql="DELETE FROM `tbl_userdetails` WHERE id =$id";
$outcome=mysqli_query($con,$delete_sql);
if($outcome==true){
     echo "<script>
        window.location.href='order_details.php';
    </script>;";
}

?>