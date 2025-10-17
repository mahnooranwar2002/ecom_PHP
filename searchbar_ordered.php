<?php
include("connect.php");
$sreach_order=$_POST['sreach_ordered'];
$sql="SELECT * FROM tbl_userdetails WHERE id like '%$sreach_order%' OR username like '%$sreach_order%'";
$myresult=mysqli_query($con,$sql);
 echo mysqli_error($con);
foreach($myresult as $order_details){
echo"<div id='container_box'>
<h5>Your order details is given below : </h5>
<table>
    <thead>
    <th>Order Id</th>
    <th> Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Products details</th>
</thead>
<tbody>
    <tr>
        <td>$order_details[id]</td>
        <td>$order_details[username]</td>
        <td>$order_details[email]</td>
        <td>$order_details[phone]</td>
        <td>$order_details[productsdetails]</td>

        <td></td>
    </tr>
</tbody>
</table>

</div>";
} 
?>
