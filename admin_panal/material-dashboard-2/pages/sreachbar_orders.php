<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");
$search=$_POST['sreach_product'];
$select ="SELECT * FROM tbl_conatct WHERE NAME LIKE '%$search%'";
$result=mysqli_query($con,$select);
foreach($result as $data){
    echo "<tbody id='tbody'>";
    echo"<tr>";
    echo "<td>$data[id]</td>";
    echo "<td>$data[name]</td>";
    echo "<td>$data[email]</td>";
    echo "<td>$data[subject]</td>";
    echo "<td>$data[message]</td>";

 
 

 echo "</td>";
          echo"</tr>";

    echo "</tbody>";
}

?>