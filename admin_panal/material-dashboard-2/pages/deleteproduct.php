
<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");
session_start();
if(!isset($_SESSION['name'])){
  header('location:error.php');
}
$id=$_GET['id'];
echo $id;
$delect="DELETE FROM tbl_products where id= $id";
$result_set=mysqli_query($con,$delect);
if($result_set==true){
    echo "<script>
    window.location.href = 'tables.php';
</script>";
}

?>
