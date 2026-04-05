<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="./css/home.css">
    <link rel="stylesheet" href="./css/form.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
    <link rel="stylesheet" href="./css/font-awesome-4.7.0/css/font-awesome.css">
    <title>Add Class</title>
</head>
<body>
        
    <div class="title">
        <a href="dashboard.php"><img src="./images/logo1.png" alt="" class="logo"></a>
        <span class="heading">Dashboard</span>
        <a href="logout.php" style="color: white"><span class="fa fa-sign-out fa-2x">Logout</span></a>
    </div><div class="main">
        <form action="" method="post">
            <fieldset>
                <legend>Add Faculty</legend>
                <input type="text" name="Faculty_name" placeholder="Faculty Name">
                <input type="text" name="Faculty_id" placeholder="Faculty ID">
                <input type="submit" value="Submit">
            </fieldset>        
        </form>
    </div>

    <div class="footer">
        <!-- <span>Designed & Coded By Jibin Thomas</span> -->
    </div>
</body>
</html>


<?php 
	include('init.php');
    include('session2.php');

    if (isset($_POST['Faculty_name'],$_POST['Faculty_id'])) {
        $name=$_POST["Faculty_name"];
        $id=$_POST["Faculty_id"];

        // validation
        if (empty($name) or empty($id) or preg_match("/[a-z]/i",$id)) {
            if(empty($name))
                echo '<p class="error">Please enter Faculty</p>';
            if(empty($id))
                echo '<p class="error">Please enter Faculty id</p>';
            if(preg_match("/[a-z]/i",$id))
                echo '<p class="error">Please enter valid Faculty id</p>';
            exit();
        }

        $sql = "INSERT INTO `faculty` (`name`, `id`) VALUES ('$name', '$id')";
        $result=mysqli_query($conn,$sql);
        
        if (!$result) {
            echo '<script language="javascript">';
            echo 'alert("Invalid class name or class id")';
            echo '</script>';
        } else{
            echo '<script language="javascript">';
            echo 'alert("Successful)';
            echo '</script>';
        }
    }

?>