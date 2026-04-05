<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Page</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="./font-awesome-4.7.0/css/font-awesome.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
</head>
<body>
    <div class="title">
        <span>Student Result Management System</span>
    </div>
<a href="http://localhost/srms-master/" style="color: white"><span class="fa fa-sign-out fa-2x">home</span></a>

<div class="main">
        <div class="login">
          <form action="" method="post" name="login">
            <fieldset>
            <legend class="heading">Staff Login</legend>
        <input type="text" name="username" placeholder="Username" autocomplete="off">
        <input type="password" name="password" placeholder="Password" autocomplete="off">
        <input type="submit" value="Login">
                </fieldset>
            </form>    
        </div>
           

                    
                </fieldset>
            </form>
        </div>
    </div>

</body>
</html>

<?php
    
    include("init.php");
    session_start();

    if (isset($_POST["username"],$_POST["password"]))
    {
        $username=$_POST["username"];
        $password=$_POST["password"];
        $sql = "SELECT * FROM faculty WHERE username='$username' AND password='$password'";
        $result=mysqli_query($conn,$sql);

        // $row=mysqli_fetch_array($result);
        $count=mysqli_num_rows($result);
        
        if($count==1) {
            $_SESSION['login_user']=$username;
            header("Location:staffdashboard.php");
        }else {
            echo '<script language="javascript">';
            echo 'alert("Invalid Username or Password")';
            echo '</script>';
        }
        
    }
?>

