<?php
include ('connect.php');
session_start();
if(!isset($_SESSION['username'])){
    header('location:login.php');
}
include("header.php");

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
        
        
    } 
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
        .cartcount{
            position: absolute;
            /* background-color: #7AB730; */
            width:100%;
            height: 50%;
            top: -15%;
            border-radius: 50%;
            left: 20px;
            text-align: center;
            color: #7AB730;
            padding: 7px;
            
        }
        .table table{
            width: 100%;
         
            margin-top: 15px;
            border-radius: 15px;
        }
        .table table thead{
            background-color: #7AB730;
            padding: 5px;
            text-align: center;
            color: white;
        }.table table thead th{
            padding: 8px;
        }
        .table table tbody tr td{
           text-align: center;
        }
        .table table tbody tr td img{
            height: 100px;
            width: 100px;
           
        }
        .table table tbody tr td a {
            padding:5px;
            background-color: #7AB730;
            color: white;
            margin: 3px;
            border-radius: 5px;
        }
        .table table tbody tr td a:hover{
            box-shadow: 6px 3px 5px grey;
        }
        .total{
            color: red;
            text-align: right;
          
            border: 5px solid red;
           
            
        }
        .totalsum{
         
            text-align: right;
            height: 6px;
            padding: 1px;
            padding-right: -20px;
        }
        .totalsum h4{
            color: red;
        
        }
        #bottompart{
            width: 100%;
          
            
            padding: 35px;
        }
        #bottomchildren .bottomchild_part{
         background-color: #7AB730;
         height: 100%;
         width: 100%;
         border-radius: 3px;
         padding: 5px;
         text-align: center;
         margin: 8px;
        }
        #bottomchildren .col a{
            color: white;
            text-align: center;
            padding: 25px;
          

        }
        #bottomchildren .bottomchild_part2{
         background-color: red;
         height: 100%;
         width: 100%;
         border-radius: 3px;
         padding: 5px;
         text-align: center;
         margin: 5px;

        }
        #bottomchildren .bottomchild_part2 a{
            color: white;
            text-align: center;
            padding: 25px;
          

        }
        .box{
            margin-top:30px;
        }

        
</style>

<body>
    <!-- Topbar Start -->

    
    <!-- Navbar End -->

    <!-- Products Start -->
    <div class="container-fluid box">
        <div class="container">
            <div class="row">
                <div class="col heading">
                    <h5> CHECK OUT DETAILS</h5>
                </div>
            </div>
        </div>
    </div>
<div class="container-fluid">
    <div class="container">
        <div class="row">
            <div class="col table">
                <table>
                    <thead>
                        <th> Product ID</th>
                        <th>Product Name</th>
                        
                        <th>Pricture Image</th>
                        <th>Product price</th>
                        <th>Quantity</th>
                        <th>Amount</th>
                        <th>Action</th>

                    </thead>
                    <tbody>
                        <?php
                        $selectcheckout="SELECT * FROM `tbl_checkout`";
                        $result=mysqli_query($con,$selectcheckout);
                        foreach ($result as $data){
                            echo "<tr>";
                                echo "<td> $data[id]</td>";

                            echo "<td> $data[name]</td>";
                            echo "<td> 
                                <img src='$data[picture]' alt='products'></td>";
                            echo "<td> $data[price]</td>";
                            
                                echo "<td> $data[quantity]</td>";
                              
                                echo "<td> $data[amount]/-</td>";

                                echo "<td><a href='delete.php?id=$data[id]'>delete</a><a href='update.php?id=$data[id]&name=$data[name]
                                &price=$data[price]&quantity=$data[quantity]'>update</a></td> ";
                          
                            // echo "<td><a href='update.php?id=$data[id]&name =$data[]'>update</a></td>";
                            echo "</tr>";
                        

                            
                        }
                              ?>
                 
                    </tbody>
                </table>
            </div>
    
        </div>
        
        </div>
        <div class="row" id="checkoutform">
         <form method="post">
            <!-- <input type="submit" value="" name="checkoutbtn">
            <?php
            if(isset($_POST['checkoutbtn'])){
                echo "<script>
                window.location.href = 'product.php';
            </script>";
            }
            ?>  -->
        
        </div>
    </div>
</div>

  <div class="container-fluid">
    <div class="container" id="bottompart">
        <div class="row" id="bottomchildren">
            <div class="col bottomchild_part">
                <a href="product.php">More shooping</a>
            </div>
            <div class="col bottomchild_part2">
                <a href="checkoutfrom.php">Checkout</a>

            </div>
            <div class="col">
                <div class="totalsum">
                    <?php
                    $sumquery = "SELECT SUM(amount) AS total_amount FROM tbl_checkout";
                    $outcome = mysqli_query($con, $sumquery);
                    
                    if ($outcome) {
                        $row = mysqli_fetch_assoc($outcome);
                        $totalAmount = $row['total_amount'];
                    
                       echo "<h4 id=grantamount>
                   
                      Total Amount: $totalAmount
                       </h4>                         
                       ";
                    } 
                    
                
                  ?>
            </div>
        </div>

    </div>

  </div>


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
    </div>
    <!-- Pricing Plan End -->
    

    <!-- Footer Start -->
   <?php include('footer.php');?>


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary py-3 fs-4 back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>