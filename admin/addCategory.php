<?php
    include_once("conn.php");
    if(!isset($_SESSION['mail']))
    {
        header("location:login.php");
    }
    if(isset($_REQUEST['btnLogout']))
    {
        session_destroy();
        header("location:login.php");
    }
    if(isset($_REQUEST['btnAddCat']))
    {
        $catName=$_REQUEST['txtCatName'];
        $qry = "SELECT * FROM tblcategory WHERE categoryname = '$catName'";
        $result = mysqli_query($con, $qry);
        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('Category name already exists. Please choose a different name.');</script>";
        } else {
            $qry = "insert into tblcategory values(null,'$catName')";
            mysqli_query($con, $qry) or die($qry);
            header("location:viewCategory.php");
        }
    }
    /* if(isset($_REQUEST['btnAddCat']))
    {
        $catName=$_REQUEST['txtCatName'];
        $qry="insert into tblcategory values(null,'$catName')";
        mysqli_query($con,$qry) or die($qry);
        header("location:viewCategory.php");
    } */
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - SB Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <script src="assets/angular.min.js"></script>
        <script src="assets/angular-route.min.js"></script>
        <script type="text/javascript">
            function valcname()
            {
                cname=document.getElementById("txtCatName").value;
                patt=/^[A-Za-z]{3,20}$/;
                if(patt.test(cname))
                {
                    document.getElementById("errmsg").setAttribute("class","alert alert-success");
                    document.getElementById("errmsg").innerHTML="Values are correct.";
                    return true;
                }
                else
                {
                    document.getElementById("errmsg").setAttribute("class","alert alert-danger");
                    document.getElementById("errmsg").innerHTML="Enter minimum 3 and maximum 15 characters only.";
                    document.getElementById("txtCatName").focus();
                    return false;
                }
            }
    </script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.html">Admin Room</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                
            </ul>
            <form method="post">
                <input type="submit" class="form-control" style="width:100px" name="btnLogout" value="Logout">
            </form>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Interface</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Category
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="viewCategory.php">View Category</a>
                                    <a class="nav-link" href="addCategory.php">Add Category</a>
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Products
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="viewProduct.php">View Products</a>
                                    <a class="nav-link" href="addProduct.php">Add Products</a>
                                </nav>
                            </div>
                            <a class="nav-link" href="users.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                View Users
                            </a>
                            <a class="nav-link" href="profile.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Profile
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Start Bootstrap
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container">
                        <div class="row mx-3">
                            <div class="col-md-12">
                                <form class="border border-1 p-3">
                                    <div id="errmsg" name="errmsg"></div>
                                    <h2 class="text-center mb-3">Add Category</h2>
                                    <div class="mb-3">
                                        <label class="fs-4 mb-3" for="txtCatName">Enter Category Name : </label>
                                        <input type="text" name="txtCatName" onblur="valcname();" id="txtCatName" class="form-control">
                                    </div>
                                    <div class="d-flex justify-content-evenly">
                                        <input type="submit" class="w-25 btn btn-dark" name="btnAddCat" value="Add Category">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>