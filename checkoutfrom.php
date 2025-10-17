<?php
include('connect.php');

$select_iteam="SELECT * FROM tbl_checkout";
$outcome=mysqli_query($con,$select_iteam);
if(mysqli_num_rows($outcome)>0){
    while($product_items=mysqli_fetch_assoc($outcome)){
        $product_name[]=$product_items['name'].'('.$product_items['quantity'].')';
        $productprice=$product_items['price']*$product_items['quantity'];
    }
}
if(isset($_POST['checkout'])){
   
    $ptotal_product=implode(', ', $product_name);
$name=$_POST['username'];
$email=$_POST['useremail'];
$number=$_POST['number'];
$add=$_POST['add'];
$payment_mode=$_POST['payment_mode'];
$query="INSERT INTO `tbl_userdetails`( `username`, `email`, `phone`, `address`, `payment`, `productsdetails`) VALUES ('$name','$email',$number,'$add','$payment_mode','$ptotal_product')";
$result=mysqli_query($con,$query);
if($result==true){
    echo "<script>
 alert('your order has been booked');
 </script>";

$SELECT_user="SELECT * FROM tbl_userdetails";
$result=mysqli_query($con,$SELECT_user);
foreach($result as $data){

}

echo "<script>
window.location ='customerdetails.php?id=$data[id]' ;
   </script>";
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin: 0%;
            padding: 0%;
            box-sizing: border-box;

        }
        .box{
            width: 100%;
            height: 100vh;
          position: relative;
           background-color: rgba(128, 128, 128, 0.419);
           background-image: url('cat-and-dog-sleeping-together-liwo6objwrg9pnvp.jpg');
           background-position: center;
           background-repeat: no-repeat;
           background-size: cover;
        }
        .box_itemspart{
            width: 50%;
            /* height: 80%; */
            position: absolute;
            left: 25%;
            top: 10%;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            justify-items: center;
            /* background-color: red; */
              
        } .box_itemspart h3{
            margin: 10px;
            font-size: 1.5em;
            border: 3px solid #7AB730;
            padding: 5px;
            border-radius: 15px;
            color: white;
        }
        .box_itemspart2{
            width: 50%;
            /* height: 80%; */
            position: absolute;
            left: 25%;
            top: 20%;
            display: flex;
            justify-content: center;
            justify-items: center;
            /* background-color: red; */
        }.box_itemspart2 form{
            width: 100%;
            height: 100%;
            text-align: center;
         
            border-radius: 25px;
            padding: 25px;
        }
        .box_itemspart2 form h4{
            font-size: large;
            margin-top:10px;
            font-weight: bolder;
            color: white;
        }
        .box_itemspart2 form input[type="text"]{
            padding: 5px;
            height: 40px;
            width: 100%;
            margin-top: 15px;
            border-radius: 4px;
            border: none;
            outline: none;
        }
        .box_itemspart2 form input[type="text"]:focus{
           border: #7AB730 3px solid ;
        }
        .box_itemspart2 form textarea{
            padding: 5px;
            height: 60px;
            width: 100%;
            margin-top: 15px;
            border-radius: 4px;
            border: none;
            outline: none;
        }
        .box_itemspart2 form select{
            padding: 5px;
            height: 40px;
            width: 100%;
            margin-top: 15px;
            border-radius: 4px;
            border: none;
            outline: none;
        }
        .box_itemspart2 form textarea:focus{
            border: #7AB730 3px solid ;
        }
        .box_itemspart2 form input[type="submit"]{
            padding: 5px;
            height: 40px;
            width: 100%;
            margin-top: 15px;
            border: none;
            border-radius: 4px;
            background-color:  #7AB730;
            color: white;
            font-size: large;
         
        }
        .box_parent{
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0%;
            background-color: rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body>
    <!-- #region -->
    <div class="box">
        <div class="box_parent">
        <div class="box_itemspart">
            <?php
            foreach ($outcome as $data){
               echo "<h3>$data[name]</h3>";
            } 
           ?>
        </div>
        <div class="box_itemspart2">
            <form action="" method="post" autocomplete="off">
               <h4>enter your details</h4>
        
                <input type="text" name="username" id="" placeholder="Enter your name" required>
                <input type="text" name="useremail" placeholder="Enter your email" required>
                <input type="text" name="number" placeholder="Enter your Number" required>
                <textarea name="add" id="" cols="30" rows="10" placeholder="enter your adress" required></textarea>
                <select name="payment_mode" id="" required>
                    <option value="#">Choice your payment</option>
                    <option value="cash">Cash</option>
                    <option value="bank">bank</option>
                </select>
                <input type="submit" value="book now" name="checkout">
            </form>
        </div>
    </div>
</div>
   
</body>
</html>