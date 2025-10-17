<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");
$id=$_GET['id'];
$delete="DELETE FROM `tbl_user` WHERE id =$id";
$result=mysqli_query($con,$delete);
if($result==true){
    echo "<script>
    window.location.href = 'user_details.php';
</script>";
}
?>