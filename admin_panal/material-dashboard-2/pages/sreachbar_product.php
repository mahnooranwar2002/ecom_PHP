
<?php
$con = mysqli_connect("localhost", "root", "", "db_petshoparttocart");

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

$search_text = $_POST['sreach_product'];
$selectquery = "SELECT * FROM tbl_products WHERE name LIKE '%$search_text%'";
$query = mysqli_query($con, $selectquery);
?>



    

    <?php
    echo " <div class='table-responsive p-0' id='boxxxxx'>";
    echo "<tbody id='tbody'>";

        foreach ($query as $data) {
            echo "<tr>";
            echo "<td>{$data['id']}</td>";
            echo "<td>{$data['name']}</td>";
            echo "<td><img src='{$data['picture']}' alt='{$data['name']} Image'></td>";
            echo "<td>{$data['price']}</td>";
            echo "<td>
                    <a href='deleteproduct.php?id={$data['id']}' class='delete'>Delete</a> 
                    <a href='updateproduct.php?id={$data['id']}&name={$data['name']}&price={$data['price']}&picture={$data['picture']}' class='update'>Update</a>
                  </td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</div>";
        mysqli_close($con);
        
        ?>
    


