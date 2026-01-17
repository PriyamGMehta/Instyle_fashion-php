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
    if(isset($_REQUEST['did']))
    {
        $id=$_REQUEST['did'];
        $qry="delete from tblproduct where productid=$id";
        mysqli_query($con,$qry) or die($qry);
    }
    $qry="select * from tblproduct p,tblcategory c where p.categoryid=c.categoryid";
    if(isset($_REQUEST['btnHigh']))
    {
        $qry.=" order by price desc";
    }
    if(isset($_REQUEST['btnLow']))
    {
        $qry.=" order by price";
    }
    if(isset($_REQUEST['btnName']))
    {
        $qry.=" order by title";
    }
    if(isset($_REQUEST['btnSearch']))
    {
        $name=$_REQUEST['txtSname'];
        $qry.=" and title like '%$name%'";
    }
    $res=mysqli_query($con,$qry) or die($qry);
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
                                <h2 class="text-center p-3">View Product</h2>
                                <form class="border border-1 p-3" method="post">
                                    <input type="submit" class="form-control btn btn-outline-dark" style="width:100px" name="" value="Reset">
                                    <input type="submit" name="btnHigh" class="form-control btn btn-outline-dark" style="width:200px" value="Sort by price High to Low">
                                    <input type="submit" class="form-control btn btn-outline-dark" style="width:200px" name="btnLow" value="Sort by price Low to High">
                                    <input type="submit" name="btnName" class="form-control btn btn-outline-dark" style="width:150px" value="Sort by Name"><br>
                                    Search By Name <input type="text" style="width:150px" name="txtSname" id=""> <input type="submit" class="btn btn-outline-dark w-25" name="btnSearch">
                                </form>
                                <table class="table table-hover" border=1 width="100%" align=center>
                                    <tr class="bg-dark text-light">
                                        <th>Product ID</th>
                                        <th>Title</th>
                                        <th>MRP</th>
                                        <th>Price</th>
                                        <th>Category ID</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Operations</th>
                                    </tr>
                                <?php
                                    while($x=mysqli_fetch_array($res))
                                    {
                                ?>
                                    <tr>
                                        <td><?php echo $x['productid']?></td>
                                        <td><?php echo $x['title']?></td>
                                        <td><?php echo $x['mrp']?></td>
                                        <td><?php echo $x['price']?></td>
                                        <td><?php echo $x['categoryname']?></td>
                                        <td><?php echo $x['des']?></td>
                                        <td>
                                            <img src="images/<?php echo $x['img']?>" height="150px">
                                        </td>
                                        <td>
                                            <a class="text-dark" style="text-decoration:none;" href="updateProduct.php?uid=<?php echo $x['productid']?>">Update</a>
                                            <a class="text-dark" style="text-decoration:none;" href="viewProduct.php?did=<?php echo $x['productid']?>">Delete</a>
                                        </td>
                                    </tr>
                                <?php
                                    }    
                                ?>
                                </table>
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