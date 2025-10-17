
<?php
$con = mysqli_connect("localhost", "root", "", "db_petshoparttocart");

// Check connection


$search_text = $_POST['sreach_userdetails'];
$selectquery = " SELECT * FROM tbl_user WHERE username LIKE '%$search_text%'";
$query = mysqli_query($con, $selectquery);
?>



    

    <?php
    echo "<div class='conatiner_box'>";
    echo "<tbody id='tbody'>";

        
                  foreach($query as $row){
                    echo "<tr>";
                    echo"<td>$row[id]</td>";
                    echo"<td>$row[username]</td>";
                    echo"<td>$row[email]</td>";
                    echo"<td>$row[password]</td>";
                    echo"<td>$row[status]</td>";
                    echo"<td><a class='deleteuser' href='delete_user.php?id=$row[id]'>delete</a>
                    <a class='updateuser' href='update_user.php?id=$row[id]&username=$row[username]&email=$row[email]&password=$row[password]'>Update</a>
                    </td>";
                    if($row['status']==1){
                     echo "<td><a href='activeuser.php?id=$row[id]' class='actuser'>deactive </a> </td>";
                    }
                    else  if($row['status']==0){
                      echo "<td><a href='deactiveuser.php?id=$row[id]' class='deactuser'>active </a> </td>";
                     }
                    
                    echo "</tr>";
                  }
        
        
        echo "</tbody>";
        echo "</div>";
       
        ?>
    


