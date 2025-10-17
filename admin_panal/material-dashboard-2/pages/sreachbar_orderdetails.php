<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");
$search_ordered=$_POST['sreach_ordered'];
$sql="SELECT * FROM tbl_userdetails WHERE username LIKE '%$search_ordered%'";
$result=mysqli_query($con,$sql);
foreach($result as $data){
   
                        echo"<div id='card-content'>";
                        echo " <h4>ID : $data[id]</h4> ";
                        echo " <h4>NAME : $data[username]</h4> ";
                        echo " <h4>EMAIL : $data[email]</h4> ";
                        echo " <h4>Phone : $data[phone]</h4> ";
                        echo " <h4>PRODUCT DEATIALS : $data[productsdetails]</h4> ";
                        echo" <button class='btnnn'><a href='order_detailsdelete.php?id=$data[id]'>delete</a></button>";
                       echo" <button class='btnnn1'><a href='order_details.php?id=$data[id]'>Update</a></button>";
                        echo"</div>";
                       
}
?>