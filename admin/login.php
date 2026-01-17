<?php 
    include_once("conn.php");
    if(isset($_SESSION['mail']))
    {
        header("location:dashboard.php");
    }
    if(isset($_REQUEST['btnLogin']))
    {
        $uname=$_REQUEST['txtUname'];
        $pwd=$_REQUEST['txtPwd'];
        $mail=$_REQUEST['txtEmail'];
        $qry="select * from tbluser where password='$pwd' and email='$mail'";
        $res=mysqli_query($con,$qry) or die("Fail");
        if(mysqli_num_rows($res)>0)
        {
            $userdata=mysqli_fetch_array($res);
            $_SESSION['uid']=$userdata['userid'];
            $_SESSION['mail']=$userdata['email'];
            header("location:dashboard.php");
        }
        else
        {
            header("location:login.php");
        }
    }
?>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <link rel="stylesheet" href="assets/bootstrap.min.css">
        <script type="text/javascript" src="assets/bootstrap.min.js"></script>
        <script type="text/javascript" src="assets/bootstrap.bundle.min.js"></script>
        <script src="assets/angular.min.js"></script>
        <script src="assets/angular-route.min.js"></script>
        <style media="screen">
        *,
        *:before,
        *:after {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        form {
            height: 520px;
            width: 400px;

            color: black;
            position: absolute;
            transform: translate(-50%, -50%);
            top: 50%;
            left: 50%;
            border-radius: 10px;
            backdrop-filter: blur(30px);
            border: 2px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 40px rgba(8, 7, 16, 0.6);
            padding: 50px 35px;
        }

        form * {
            font-family: 'Poppins', sans-serif;
            /*color: black;*/
            color: #ffffff;
            letter-spacing: 0.5px;
            outline: none;
            border: none;
        }

        form h3 {
            font-size: 32px;
            font-weight: 500;
            line-height: 42px;
            text-align: center;
        }

        label {

            display: block;
            margin-top: 30px;
            font-size: 16px;
            font-weight: 500;
        }

        input {
            display: block;
            height: 50px;
            width: 100%;
            background-color: white;
            background-color: rgba(255, 255, 255, 0.07);
            border-radius: 3px;
            padding: 0 10px;
            margin-top: 8px;
            font-size: 14px;
            font-weight: 300;
        }

        ::placeholder {
            color: #e5e5e5;
        }

        button {
            margin-top: 50px;
            width: 100%;
            background-color: #ffffff;
            color: #080710;
            padding: 15px 0;
            font-size: 18px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
        }

        .social {
            margin-top: 30px;
            display: flex;
        }

        .social div {
            background: red;
            width: 150px;
            border-radius: 3px;
            padding: 5px 10px 10px 5px;
            background-color: rgba(255, 255, 255, 0.27);
            color: #eaf0fb;
            text-align: center;
        }

        .social div:hover {
            background-color: rgba(255, 255, 255, 0.47);
        }

        .social .fb {
            margin-left: 25px;
        }

        .social i {
            margin-right: 4px;
        }
    </style>
    </head>
    <body>
        <div class="container">
            <div class="row">
                
                <div class="col-md-12">
                    <img src="images/home-4.jpg" class="w-100" height="730px">
                    <form class="border border-1 p-3" method="post">
                        <div class="mb-3">
                            <label class="fs-4 mb-3">Enter Username</label>
                            <input type="text" required name="txtUname" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="fs-4 mb-3">Enter Password</label>
                            <input type="password" required name="txtPwd" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="fs-4 mb-3">Enter Email</label>
                            <input type="email" required name="txtEmail" class="form-control">
                        </div>
                        <div class="d-flex justify-content-evenly">
                            <input type="submit" name="btnLogin" class="w-25 btn btn-dark" value="Login">
                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </body>
</html>