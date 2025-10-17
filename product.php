<?php
include ('connect.php');
session_start();
if(!isset($_SESSION['username'])){
    header('location:login.php');
}
include('header.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>PET SHOP - Pet Shop Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Roboto:wght@700&display=swap" rel="stylesheet">  

    <!-- Icon Font Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css"
    rel="stylesheet"
/>
   
</head>
<style>
    #mah{
    
        display:flex;
        justify-content: center;
        justify-items: center;
        flex-wrap: wrap;

    }
    #mah .card{
        margin: 20px;
        width: 80%;
        padding: 10px;
        box-shadow:  4px 3px 8px grey inset;
        border-radius: 25px;
    }
    .price{
        text-align: right;
    }
    #mah .card img{
        height: 50%;
       
    }
    #mah .card h2 {
     text-align: center;
     padding: 5px;
     margin-top: 5px;
    }
    .cartbtn{
        border-radius: 15px;
    }.cartbtn:hover{
        color: white;
        box-shadow: 6px 7px 8px grey;
    }

    .heading{
        text-align: center;
        background-color:#7AB730;
        padding: 8px;
        border-radius: 10px;
        color: white;
    }.heading h5{
        color: white;
        padding: 5px;
    }
    .massage{
        /* display: none; */
        color: red;
        
        
    } #error_wishlist,
        .error{
            text-align: center;
          display: none;
        }
        .user{
            font-size: 1.5em;
            margin-top: 25px;
            margin-left: 5px;
            position: relative;

        }
        
        .wishlistbtn:hover{
        color: white;
        box-shadow: 6px 7px 8px grey;
    }
    #from{
       
        text-align: center;
    }
    .form1{
        width: 100%;
        text-align: center;
        
    }
    #text_deatials{
        margin-top: 30px;
        border: none;
outline: none;
background-color:aliceblue ;
margin: 5px;
padding: 8px;
height: 30px;
width: 30%;
border: 2px solid black;
border-radius: 7px;
    }
    #text_btn{
        margin-top: 30px;
        background-color: #7AB730;
  color: white;
  outline: none;
  border: none;
  border-radius: 7px;
    }
    .wishlistbtn{
        background-color: #7AB730;
        color: white;
    }
    
    
</style>

<body>
    <!-- Topbar Start -->
    
    <!-- Topbar End -->


    <!-- Navbar Start -->
    
    <!-- Navbar End -->

    <!-- Products Start -->
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col" id="from">
                    <form  method="post" class="from1">
                        <input type="text" name="" id="text_deatials" placeholder="sreach by name ">
                        <input type="submit" value="sreach " id="text_btn">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="container">
            
            <div class="row">

                <div class="col heading">
                    <h5> LASTEST PRODUCT</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col  error">
                <h4 class=massage>THIS PRODUCT IS ALREADY ADDED</h4>
                </div>
                <div class="col" id="error_wishlist">
                    <h4 class=massage>THIS PRODUCT IS ALREADY ADDED IN WISH LIST</h4>
                </div>
            </div>
        </div>
    </div>

<div class="container-fluid" >
 
        <div id="mah">
<?php
 $selcetproduct ="SELECT * FROM tbl_products";
 $set=mysqli_query($con,$selcetproduct);
 
 if(mysqli_num_rows($set)>0 ) {
    while($fetchproduct=mysqli_fetch_assoc($set)){

   

?>

 <form action="" method="post">

    <div class="card">
        <img src="<?php echo $fetchproduct['picture']?>" alt="">
        <input type="hidden" name="image" value="<?php echo $fetchproduct['picture']?>">
        <h2 ><?php echo $fetchproduct['name']?> </h2>
        <input type="hidden" name="name" value="<?php echo $fetchproduct['name']?>">
        <h3 class="price"><?php echo $fetchproduct['price']?></h3>
        <input type="hidden" name="price" value="<?php echo $fetchproduct['price']?>">
        <input type="submit" value="Add to cart" name ="addtocartbtn" class="btn btn-primary w-100 py-3 cartbtn" >
        <input type="submit" value="Add to wish-list" name ="wishlist_btn" class="btn  w-100 py-3 wishlistbtn" >
    </div>
</form> 


<?php

}

}
?>
<?php
if(isset($_POST['addtocartbtn'])){
    


    $picture=$_POST['image'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $quantity=1;
    $amount=$price*$quantity;
    
    $selectquery ="SELECT * FROM `tbl_checkout` WHERE name ='$name'";
    $outcome=mysqli_query($con,$selectquery);
    if($data=mysqli_num_rows($outcome)>0){
        echo "<script>
        document.getElementsByClassName('error')[0].style.display = 'initial';
    </script>
    ";
    }
    else{
        $insert_data="INSERT INTO `tbl_checkout`( `picture`, `name`, `price`, `quantity`, `amount`) VALUES ('$picture','$name','$price',$quantity,$amount)"; 
        $result=mysqli_query($con,$insert_data);
        $message[]="this product is added";

    }

    // $insert_data="INSERT INTO `tbl_checkout`(`picture`, `name`, `price`) VALUES ()";
}
if(isset($_POST['wishlist_btn'])){
    $picture=$_POST['image'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $quantity=1;
    $amount=$price*$quantity;
    $slect="SELECT * FROM `tbl_wishlist` WHERE name ='$name'";
    $data=mysqli_query($con,$slect);
    if($outcome=mysqli_num_rows($data)>0){
        echo "<script>
        document.getElementById('error_wishlist').style.display = 'initial';
    </script>
    ";
    }
    else{
        $wishlist="INSERT INTO `tbl_wishlist`( `picture`, `name`, `price`, `quantity`, `amount`) VALUES ('$picture','$name','$price',$quantity,$amount)";
        $conq=mysqli_query($con,$wishlist);
    }
 
}
?>

    </div>
</div>

</div>  
 <!-- $wishlist="INSERT INTO `tbl_wishlist`( `picture`, `name`, `price`, `quantity`, `amount`) VALUES ('$picture','$name','$price',$quantity,$amount)";
    $conq=mysqli_query($con,$wishlist); -->

    <!-- Offer End -->


    <!-- Pricing Plan Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="border-start border-5 border-primary ps-5 mb-5" style="max-width: 600px;">
                <h6 class="text-primary text-uppercase">Pricing Plan</h6>
                <h1 class="display-5 text-uppercase mb-0">Competitive Pricing For Pet Services</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="bg-light text-center pt-5 mt-lg-5">
                        <h2 class="text-uppercase">Basic</h2>
                        <h6 class="text-body mb-5">The Best Choice</h6>
                        <div class="text-center bg-primary p-4 mb-2">
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top"
                                    style="font-size: 22px; line-height: 45px;">$</small>49<small
                                    class="align-bottom" style="font-size: 16px; line-height: 40px;">/
                                    Mo</small>
                            </h1>
                        </div>
                        <div class="text-center p-4">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>HTML5 & CSS3</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Bootstrap v5</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Responsive Layout</span>
                                <i class="bi bi-x fs-4 text-danger"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Browsers Compatibility</span>
                                <i class="bi bi-x fs-4 text-danger"></i>
                            </div>
                            <a href="" class="btn btn-primary text-uppercase py-2 px-4 my-3">Order Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bg-light text-center pt-5">
                        <h2 class="text-uppercase">Standard</h2>
                        <h6 class="text-body mb-5">The Best Choice</h6>
                        <div class="text-center bg-dark p-4 mb-2">
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top"
                                    style="font-size: 22px; line-height: 45px;">$</small>99<small
                                    class="align-bottom" style="font-size: 16px; line-height: 40px;">/
                                    Mo</small>
                            </h1>
                        </div>
                        <div class="text-center p-4">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>HTML5 & CSS3</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Bootstrap v5</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Responsive Layout</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Browsers Compatibility</span>
                                <i class="bi bi-x fs-4 text-danger"></i>
                            </div>
                            <a href="" class="btn btn-primary text-uppercase py-2 px-4 my-3">Order Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bg-light text-center pt-5 mt-lg-5">
                        <h2 class="text-uppercase">Extended</h2>
                        <h6 class="text-body mb-5">The Best Choice</h6>
                        <div class="text-center bg-primary p-4 mb-2">
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top"
                                    style="font-size: 22px; line-height: 45px;">$</small>149<small
                                    class="align-bottom" style="font-size: 16px; line-height: 40px;">/
                                    Mo</small>
                            </h1>
                        </div>
                        <div class="text-center p-4">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>HTML5 & CSS3</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Bootstrap v5</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Responsive Layout</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span>Browsers Compatibility</span>
                                <i class="bi bi-check2 fs-4 text-primary"></i>
                            </div>
                            <a href="" class="btn btn-primary text-uppercase py-2 px-4 my-3">Order Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pricing Plan End -->
    

    <!-- Footer Start -->
    <?php
    include("footer.php");
    ?>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary py-3 fs-4 back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script>
        $(document).ready(function(){
            $(document).on("click","#text_btn",function(){
                // alert("mah")
                event.preventDefault();
                var sreach_product= $("#text_deatials").val();
                $.ajax({
                    type:"POST",
                    url:"sreach_product_bar.php",
                    data:{sreach_product:sreach_product},
                    success:function(sreach){
                        $(" #mah .card").html(sreach)

                    }
                })
            })
        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>