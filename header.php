<?Php

?>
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
<style>
    #container_box{
    padding: 25px;
    }.cartcount{
            position: absolute;
            /* background-color: #7AB730; */
            width:100%;
            height: 50%;
            top: 10%;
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
            top: 10%;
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
</style>
</head>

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
                        ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow-sm py-3 py-lg-0 px-3 px-lg-0">
        <a href="index.html" class="navbar-brand ms-lg-5">
            <h1 class="m-0 text-uppercase text-dark"><i class="bi bi-shop fs-1 text-primary me-3"></i>Pet Shop</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="index.php" class="nav-item nav-link ">Home</a>
                <a href="about.php" class="nav-item nav-link">About</a>
                <!-- <a href="service.php" class="nav-item nav-link">Service</a> -->
                <a href="product.php" class="nav-item nav-link">Product</a>
                <?php
                if(!isset($_SESSION['username'])){
                    echo " <a href='login.php' class='nav-item nav-link'>login </a> ";
                }
                else{
                    echo " <a href='logout.php' class='nav-item nav-link'>logout</a> ";
                }
                
                ?>
               <?php
               
               $selectcount='SELECT * FROM tbl_checkout';
               $conqa=mysqli_query($con,$selectcount);
               $mydata=mysqli_num_rows($conqa);
               $selectcount="SELECT * FROM tbl_wishlist";
                        $conqa=mysqli_query($con,$selectcount);
                        $mywish=mysqli_num_rows($conqa);
                        
               
               if(isset($_SESSION["username"])){
                echo "<a href='checkout.php' class='nav-item nav-link '><i class='ri-shopping-cart-line user'>
                
                    <div class='cartcount'>
                     $mydata
                        
                    </div>
                </i>
                </a>
                <a href='wishlist.php' class='nav-item nav-link '><i class='ri-heart-line user icon'>
              
                    <div class='wishlistcount'>
                        
                        $mywish
                       
                    </div>
                    </i></a>";
               }
               ?>
                
                
                <a href="contact.php" class="nav-item nav-link nav-contact bg-primary text-white px-5 ms-lg-5">Contact <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </nav>