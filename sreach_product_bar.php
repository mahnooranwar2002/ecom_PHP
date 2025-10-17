<!--  
<?php
include("connect.php");

$product_search = mysqli_real_escape_string($con, $_POST["sreach_product"]); // Use mysqli_real_escape_string to prevent SQL injection

$select_products = "SELECT * FROM tbl_products WHERE name LIKE '%$product_search%'";
$data = mysqli_query($con, $select_products);

foreach ($data as $data) {
    echo "<div class='card'>
    <img src='" .$fetchproduct['picture'] . "'>
    <input type='hidden' name='image' value='" . $fetchproduct['picture'] . "'>
    <h2>'" . $fetchproduct['name'] . "'</h2>
    <input type='hidden' name='name' value='" . $fetchproduct['name'] . "'>
    <h3 class='price'>'" . $fetchproduct['price'] . "'</h3>
    <input type='hidden' name='price' value='" . $fetchproduct['price'] . "'>
    <input type='submit' value='Add to cart' name='addtocartbtn' class='btn btn-primary w-100 py-3 cartbtn'>
    <input type='submit' value='Add to wish-list' name='wishlist_btn' class='btn w-100 py-3 wishlistbtn'>
</div>";
}

?>

-->