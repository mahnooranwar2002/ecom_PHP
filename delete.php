<?php
include('connect.php');
$id=$_GET['id'];
$delect_Product="DELETE  FROM tbl_checkout where id ='$id'";
$deletesuccss=mysqli_query($con,$delect_Product);
if($deletesuccss==true){
    echo "<script>
    window.location.href = 'checkout.php';
</script>";
}
?>