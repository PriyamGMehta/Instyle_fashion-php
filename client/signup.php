<?php 
    include_once("conn.php");
    if(isset($_SESSION['mail']))
    {
        header("location:home.php");
    }
    if(isset($_REQUEST['btnRegister']))
    {
        $name=$_REQUEST['txtname'];
        $email=$_REQUEST['txtemail'];
        $pwd=$_REQUEST['txtpwd'];
        $gender=$_REQUEST['gender'];
        $hobby=$_REQUEST['hobby'];
            
        $qry="insert into tbluser values(null,'$name','$pwd','$email','$gender','$hobby')";
        mysqli_query($con,$qry) or die($qry);
        header("location:signin.php");
        /* 
        while($x=mysqli_fetch_array($res))
        {
          if($x['email']==$email && $x['password']==$pwd)
          {
            echo "Cannot Register, email id already exists";
            header("location:signin.php");
          }
          else 
          {
            $qry="insert into tbluser values(null,'$name','$pwd','$email','$gender','$hobby')";
            mysqli_query($con,$qry) or die($qry);
            header("location:signin.php");
          }
        } */
    }
?>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" type="text/css" href="bootstrap\bootstrap.min.css">
    <link rel="stylesheet" type="text/javascript" href="bootstrap\bootstrap.min.js">
    <script type="text/javascript">
     /*  function chknull()
      {
          name=document.getElementById("txtname").value;
          email=document.getElementById("txtemail").value;
          pwd=document.getElementById("txtpwd").value;
          rpwd=document.getElementById("txtrpwd").value;

          if(phone=="" || email=="" || pwd=="" || rpwd=="")
          {
              document.getElementById("errmsg").setAttribute("class","alert alert-danger");
              document.getElementById("errmsg").innerHTML="Fill all the fields";
          }
          else
          {
              document.getElementById("errmsg").setAttribute('class','alert alert-success');
              document.getElementById("errmsg").innerHTML="All values are correct";
          }
      } */
      function valname()
            {
                name=document.getElementById("txtname").value;
                patt=/^[A-Za-z]{3,15}$/;
                if(patt.test(name))
                {
                    document.getElementById("errmsg").setAttribute("class","alert alert-success");
                    document.getElementById("errmsg").innerHTML="Values are correct.";
                    return true;
                }
                else
                {
                    document.getElementById("errmsg").setAttribute("class","alert alert-danger");
                    document.getElementById("errmsg").innerHTML="Enter minimum 3 and maximum 15 characters only.";
                    document.getElementById("txtname").focus();
                    return false;
                }
            }
      function valemail()
      {
          email=document.getElementById("txtemail").value;
          patt=/^[A-Za-z@.]{3,15}$/;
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
      function valhbb()
      {
          hobby=document.getElementById("hobby").value;
          patt=/^[A-Za-z]{3,15}$/;
          if(patt.test(hobby))
          {
              document.getElementById("errmsg").setAttribute("class","alert alert-success");
              document.getElementById("errmsg").innerHTML="Values are correct.";
              return true;
          }
          else
          {
              document.getElementById("errmsg").setAttribute("class","alert alert-danger");
              document.getElementById("errmsg").innerHTML="Enter alphabets";
              document.getElementById("hobby").focus();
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
                    <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Register</p>
                    <div id="errmsg"></div>
                    <form method="post" class="mx-1 mx-md-4">
                      <div class="d-flex flex-row align-items-center mb-4">
                        <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                        <div class="form-outline flex-fill mb-0">
                          <input type="text" onblur="valname();" id="txtname" name="txtname" class="form-control"/>
                          <label class="form-label" for="txtname">Username</label>
                        </div>
                      </div>
                      <div class="d-flex flex-row align-items-center mb-4">
                        <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                        <div class="form-outline flex-fill mb-0">
                          <input type="password" onblur="valemail();" id="txtpwd" name="txtpwd" class="form-control" />
                          <label class="form-label" for="txtpwd">Password</label>
                        </div>
                      </div>    
                      <div class="d-flex flex-row align-items-center mb-4">
                        <i class="fas fa-lock fa-lg me-3 fa-fw"></i>
                        <div class="form-outline flex-fill mb-0">
                          <input type="email" onblur="valpwd();" id="txtemail" name="txtemail" class="form-control" />
                          <label class="form-label" for="txtemail">Email</label>
                        </div>
                      </div>
                      <div class="d-flex flex-row align-items-center mb-4">
                        <i class="fas fa-key fa-lg me-3 fa-fw"></i>
                        <div class="form-outline flex-fill mb-0">
                          <label class="form-label" for="gender">Select Gender : </label>&nbsp;&nbsp;
                          <input type="radio" name="gender" id="gender" value="Male">Male
                          <input type="radio" name="gender" id="gender" value="Female">Female
                        </div>
                      </div>
                      <div class="d-flex flex-row align-items-center mb-4">
                        <i class="fas fa-key fa-lg me-3 fa-fw"></i>
                        <div class="form-outline flex-fill mb-0">
                          <label class="form-label" for="hobby">Select Hobby : </label>&nbsp;&nbsp;
                          <input type="text" onblur="valhbb();" name="hobby" id="hobby" class="form-control"/>
                        </div>
                      </div>
                      <div class="form-check d-flex justify-content-center mb-5">
                        <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3c" />
                        <label class="form-check-label" for="form2Example3">
                          I agree all statements in <a href="#!">Terms of service</a>
                        </label>
                      </div>
                      <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                        <input type="submit" name="btnRegister" value="Register">
                        <!-- <button type="button" class="btn btn-primary btn-lg" onclick="chknull();">Register</button> -->
                      </div>
                    </form>
                    </div>
                      <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
                        <img src="images\home5.jpg"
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