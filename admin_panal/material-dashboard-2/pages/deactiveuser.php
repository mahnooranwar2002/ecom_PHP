<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");
$id=$_GET['id'];
echo $id;
$update="UPDATE tbl_user SET status = 1  where id=$id ";
$data=mysqli_query($con,$update);
if($data==true){
    echo "<script>
            window.location.href = 'user_details.php';
        </script>";
}
?>