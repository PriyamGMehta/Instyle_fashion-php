<?php 
    include_once("conn.php");
    if(isset($_SESSION['mail']))
    {
        header("location:home.php");
    }
    if(isset($_REQUEST['btnLogin']))
    {
        $pwd=$_REQUEST['txtpwd'];
        $mail=$_REQUEST['txtemail'];
        $qry="select * from tbluser where password='$pwd' and email='$mail'";
        $res=mysqli_query($con,$qry) or die("Fail");
        if(mysqli_num_rows($res)>0)
        {
            $userdata=mysqli_fetch_array($res);
            $_SESSION['uid']=$userdata['userid'];
            $_SESSION['mail']=$userdata['email'];
            header("location:home.php");
        }
        else
        {
            header("location:signin.php");
        }
    }
?>
<html> 
  <head>
  <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
        <script type="text/javascript" src="bootstrap/bootstrap.min.js"></script>
        <script src="assets/angular.min.js"></script>
        <script src="assets/angular-route.min.js"></script>
    <script type="text/javascript">
      function valemail()
      {
          email=document.getElementById("txtemail").value;
          patt=/^[A-Za-z@.]{3,20}$/;
          if(patt.test(email))
          {
              document.getElementById("errmsg").setAttribute("class","alert alert-success");
              document.getElementById("errmsg").innerHTML="Values are correct.";
              return true;
          }
          else
          {
              document.getElementById("errmsg").setAttribute("class","alert alert-danger");
              document.getElementById("errmsg").innerHTML="Enter minimum 3 and maximum 15 characters only.";
              document.getElementById("txtemail").focus();
              return false;
          }
      }
      function valpwd()
      {
          pwd=document.getElementById("txtpwd").value;
          patt=/^[A-Za-z0-9_]{3,15}$/;
          if(patt.test(pwd))
          {
              document.getElementById("errmsg").setAttribute("class","alert alert-success");
              document.getElementById("errmsg").innerHTML="Values are correct.";
              return true;
          }
          else
          {
              document.getElementById("errmsg").setAttribute("class","alert alert-danger");
              document.getElementById("errmsg").innerHTML="Enter alphabets,digits,_.";
              document.getElementById("txtpwd").focus();
              return false;
          }
      }
  </script>
  </head>
  <body>
    <section class="vh-100" style="background-color: #eee;">
      <div class="container">
        <div class="row d-flex justify-content-center align-items-center h-100">
          <div class="col-lg-12 col-xl-11">
            <div class="card text-black" style="border-radius: 25px;">
              <div class="card-body p-md-5">
                <div class="row justify-content-center">
                  <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
                    <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Sign In</p>
                    <div id="errmsg" name="errmsg"></div>
                    <form method="post" class="mx-1 mx-md-4">
                    <div class="d-flex flex-row align-items-center mb-4">
                      <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                      <div class="form-outline flex-fill mb-0">
                        <input type="email" onblur="valemail();" id="txtemail" name="txtemail" class="form-control" />
                        <label class="form-label" for="txtemail">Your Email</label>
                      </div>
                    </div>    
                    <div class="d-flex flex-row align-items-center mb-4">
                      <i class="fas fa-lock fa-lg me-3 fa-fw"></i>
                      <div class="form-outline flex-fill mb-0">
                        <input type="password" onblur="valpwd();" id="txtpwd" name="txtpwd" class="form-control" />
                        <label class="form-label" for="txtpwd">Password</label>
                      </div>
                    </div>  
                    <div class="form-check d-flex justify-content-center mb-5">
                      <input class="form-check-input me-2" type="checkbox" value="" id="txtrpwd" />
                      <label class="form-check-label" for="txtrpwd">
                        I agree all statements in <a href="#!">Terms of service</a>
                      </label>
                    </div>
                    <div>
                      <p align=center>Don't have an account? <a href="signup.php" style="text-decoration:none">Sign Up</a></p>
                    </div>
                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                      <input type="submit" value="Login" name="btnLogin" class="btn btn-primary btn-lg">
                      <!-- <button type="button" class="btn btn-primary btn-lg" id="btnSubmit" name="btnSubmit" onclick="chknull();">Sign in</button> -->
                    </div>
                    </form>
                  </div>
                  <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
                    <img src="images\home7.jpg"
                      class="img-fluid" alt="Sample image" height="490px">
                  </div>
                </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
    </section>
  </body>
</html>