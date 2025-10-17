<?php
include('connect.php');
session_start();
if(!isset($_SESSION['username'])){
    header('location:login.php');
};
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
<style>
    #box-parent{
     margin-top: 50px;
    }
    #box{
        width: 100%;
        height: 50px;
        padding: 10px;
        text-align: center;
        border-radius: 15px;
        background-color: #7AB730;
    }
    #box .heading{
        color: white;
        text-transform: uppercase;
        padding: 5px;
    }
    form{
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
width: 50%;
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
    #container_box{
    padding: 25px;
    }
    #container_box table{
        width: 100%;

    }
    #container_box table thead{
        background-color: #7AB730;
        padding: 5px;
        text-align: center;

    }
    #container_box table thead th{
        color: white;
    }
    #container_box table tbody tr{
        text-align: center;
        border-bottom: 3px solid grey;


    }
    #container_box table tbody tr  td{
       
        padding:10px;
        text-align:center;


    }
 #container_box h5{
    text-align: center;
    margin: 8px;
 }
</style>
</head>

<body>
    <!-- Topbar Start -->
    

<!-- content -->
   <div class="container-fluid" id="box-parent">
    <div class="container">
        <div class="row">
            <div class="col" id="box">
                <h5 class="heading">FIND YOUR ordered Details</h5>
            </div>

        </div>
        <div class="row">
            <div class="col" id="from">
                <form  method="post">
                    <input type="text" name="" id="text_deatials" placeholder="sreach by name or ordered id">
                    <input type="submit" value="sreach " id="text_btn">
                </form>
            </div>
        </div>
<div class="row">
    <div class="col">
        <div id="container_box"></div>
    </div>
</div>

    </div>
   </div>


        <!-- Footer Start -->
            <?php 
            include('footer.php');?>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function(){
            $(document).on("click","#text_btn",function(){
                // alert('mau');
                event.preventDefault();
                var sreach_ordered = $("#text_deatials").val();
                $.ajax({
                    type:"POST",
                    url:"searchbar_ordered.php",
                    data:{
                        sreach_ordered:sreach_ordered
                    },
                    success:function(oderes){
                       $("#container_box").html(oderes);

                    }
                })
            })
        })
    </script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>