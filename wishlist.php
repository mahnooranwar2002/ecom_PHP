<?php
include ('connect.php');
session_start();
if(!isset($_SESSION['username'])){
    header('location:login.php');
}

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
        .cartcount{
            position: absolute;
            /* background-color: #7AB730; */
            width:100%;
            height: 50%;
            top: -90%;
            border-radius: 50%;
            left: 20px;
            text-align: center;
            color: #7AB730;
            padding: 7px;
            
        }.wishlistcount{
            position: absolute;
            /* background-color: #7AB730; */
            width:100%;
            height: 50%;
            top: -70%;
            border-radius: 50%;
            left: 15px;
            text-align: center;
            color: #7AB730;
            padding: 7px;
        }
        .wishlistbtn{
            
            margin-top: 9px;
            background-color: #7AB730;
            margin-bottom: 2px;
            color: white;
            border-radius: 15px;
        }
        .wishlistbtn:hover{
        color: white;
        box-shadow: 6px 7px 8px grey;
    }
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
 
   .submit{
    background-color:#7AB730;
    margin-top:10px;
    border: none;
    color: white;
    border-radius: 6px;

   }

</style>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid border-bottom d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-lg-4 text-center py-2">
                <div class="d-inline-flex align-items-center">
                    <i class="bi bi-geo-alt fs-1 text-primary me-3"></i>
                    <div class="text-start">
                        <h6 class="text-uppercase mb-1">Our Office</h6>
                        <span>123 Street, New York, USA</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center border-start border-end py-2">
                <div class="d-inline-flex align-items-center">
                    <i class="bi bi-envelope-open fs-1 text-primary me-3"></i>
                    <div class="text-start">
                        <h6 class="text-uppercase mb-1">Email Us</h6>
                        <span>info@example.com</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center py-2">
                <div class="d-inline-flex align-items-center">
                <i class="ri-user-2-line fs-1 text-primary me-3"></i>
                    <div class="text-start">
                        <h6 class="text-uppercase mb-1">wellcome user</h6>
                        <span><?php if(!isset($_SESSION['username']))
                        { echo "no user is logined";
                        }
                        else{
                            echo "$_SESSION[username]";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow-sm py-3 py-lg-0 px-3 px-lg-0 mb-5">
        <a href="index.html" class="navbar-brand ms-lg-5">
            <h1 class="m-0 text-uppercase text-dark"><i class="bi bi-shop fs-1 text-primary me-3"></i>Pet Shop</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="index.php" class="nav-item nav-link">Home</a>
                <a href="about.php" class="nav-item nav-link">About</a>
                <!-- <a href="service.php" class="nav-item nav-link">Service</a> -->
                <a href="product.php" class="nav-item nav-link active">Product</a>
                <?php
                if(!isset($_SESSION['username'])){
                    echo " <a href='login.php' class='nav-item nav-link'>login or signup</a> ";
                }
                else{
                    echo " <a href='logout.php' class='nav-item nav-link'>logout</a> ";
                }
                
                ?>
                <a href="checkout.php" class="nav-item nav-link "><i class="ri-shopping-cart-line user">
                
                    <div class="cartcount">
                        <?php
                        $selectcount="SELECT * FROM tbl_checkout";
                        $conqa=mysqli_query($con,$selectcount);
                        $mydata=mysqli_num_rows($conqa);
                        echo "$mydata";
                        ?>
                    </div>
                </i>
                </a>
                <a href="wishlist.php" class="nav-item nav-link "><i class="ri-heart-line user icon">
              
                    <div class="wishlistcount">
                        <?php
                        $selectcount="SELECT * FROM tbl_wishlist";
                        $conqa=mysqli_query($con,$selectcount);
                        $mydata=mysqli_num_rows($conqa);
                        echo "$mydata";
                        ?>
                    </div>
                    </i></a>

                <!-- <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu m-0">
                        <a href="price.html" class="dropdown-item">Pricing Plan</a>
                        <a href="team.html" class="dropdown-item">The Team</a>
                        <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                        <a href="blog.html" class="dropdown-item">Blog Grid</a>
                        <a href="detail.html" class="dropdown-item">Blog Detail</a>
                       
                    </div> -->
                   
                </div>
                <a href="contact.html" class="nav-item nav-link nav-contact bg-primary text-white px-5 ms-lg-5">Contact <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </nav>
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col heading">
                    <h5> WISH-LIST DETAILS</h5>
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
                        $selectcheckout="SELECT * FROM `tbl_wishlist`";
                        $result=mysqli_query($con,$selectcheckout);
                        foreach ($result as $data){
                            echo "<tr>";
                                echo "<td> $data[id]</td>";

                            echo "<td name='name'> $data[name] </td>";
                            echo "<td> 
                                <img src='$data[picture]' alt='products'></td>";
                            echo "<td> $data[price]</td>";
                            
                                echo "<td> $data[quantity]</td>";
                              
                                echo "<td> $data[amount]/-</td>";

                                echo "<td><a href='deletewishlistproduct.php?id=$data[id]'>delete</a><form  method='post'>
                                <input type='submit' value='add to cart' name='submit ' class='submit'>
                              </form>";
                          
                            // echo "<td><a href='update.php?id=$data[id]&name =$data[]'>update</a></td>";
                            echo "</tr>";
                        

                            
                        }
                              ?>
                 
                    </tbody>
<?php
if(isset($_POST['submit'])){
    $name='name';
    $slect="SELECT * FROM tbl_checkout where name ='$name'";
    $myoutcome=mysqli($con,$slect);
}
?>
                </table>
            </div>
    
        </div>
        
    </body>
    </html>