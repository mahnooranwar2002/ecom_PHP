<?php
$con=mysqli_connect("localhost","root","","db_petshoparttocart");
$id=$_GET['id'];
$name=$_GET['username'];
$email=$_GET['email'];
$Password=$_GET['password'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    *{
        margin: 0%;
        padding: 0%;
        box-sizing: border-box;
    }
    .container-box{
        width: 100%;
        height: 100vh;
        background-color: #7AB730;
        position: relative;
    }
    .form_box{
        height: 50vh;
      
        width: 50%;
        position: absolute;
        left: 25%;
        top: 20%;
    }
    .form_box form{
        
        padding: 20px;

    }
    .form_box form input[type="text"]{
        width: 100%;
        margin-top: 20px;
        padding: 10px;
        height: 50px;
        border-radius: 20px;
        border: none;
        outline: none;

    }
    .form_box form input[type="submit"]{
        width: 100%;
        margin-top: 20px;
        padding: 10px;
        height: 50px;
        border-radius: 20px;
        border: none;
        background-color: black;
        color: white;
        font-size: larger;
        outline: none;

    }
</style>
<body>
    <div class="container-box">
        <div class="form_box">
        <form action="" method="post">
         <input type="text" name="name" id="" value="<?php echo $name?>" >
         <input type="text" name="email" id=""  value="<?php echo $email?>" >
         <input type="text" name="password" id=""  value="<?php echo $Password?>" >
         <input type="submit" value="Update User" name="update">
        </form>
    </div>
    </div>
    <?php
    if(isset($_POST['update'])){
        $name=$_POST['name'];
        $email_user=$_POST['email'];
        $pass=$_POST['password'];
        $update_query="UPDATE `tbl_user` SET `username`='$name',`password`='$pass',`email`='$email_user' WHERE id= $id";
        $result=mysqli_query($con,$update_query);
        if($result==true){
            echo "<script>
            window.location.href = 'user_details.php';
        </script>";
        }

    }
    ?>
</body>
</html>