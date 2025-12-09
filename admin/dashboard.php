<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
  { 
header('location:index.php');
}
else{?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Admin Dashboard</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <style>
        /* make the whole card clickable */
        .dashboard-card { text-decoration: none; color: inherit; display:block; }
        .dashboard-card .back-widget-set { transition: transform .08s ease; }
        .dashboard-card:hover .back-widget-set { transform: translateY(-4px); }
    </style>
</head>
<body>
<?php include('includes/header.php');?>
<?php include('includes/menubar.php');?>
<div class="content-wrapper">
     <div class="container">
        <div class="row">
 <?php 
// Total Listed Books
$sql = "SELECT id from tblbooks";
$query = $dbh -> prepare($sql);
$query->execute();
$listdbooks=$query->rowCount();

// Times book issued
$sql2 = "SELECT id from tblissuedbookdetails";
$query2 = $dbh -> prepare($sql2);
$query2->execute();
$issuedbooks=$query2->rowCount();

// Listed Categories
$sql4 = "SELECT id from tblcategory";
$query4 = $dbh -> prepare($sql4);
$query4->execute();
$categories=$query4->rowCount();
?>
    <div class="col-md-12" style="margin-bottom:15px;">
        <!-- Admin quick search: goes to manage-books.php (search by title + category) -->
        <form method="get" action="manage-books.php" class="form-inline">
            <div class="form-group">
                <input type="text" name="search" placeholder="Search book title..." class="form-control" />
            </div>
            <div class="form-group" style="margin-left:8px;">
                <select name="category" class="form-control">
                    <option value="0">All Categories</option>
                    <?php
                        $cats = $dbh->prepare("SELECT id, CategoryName FROM tblcategory WHERE Status=1");
                        $cats->execute();
                        $catrows = $cats->fetchAll(PDO::FETCH_OBJ);
                        foreach($catrows as $c){
                          echo '<option value="'.intval($c->id).'">'.htmlentities($c->CategoryName).'</option>';
                        }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-left:8px;">Search</button>
        </form>
    </div>

                    <div class="col-md-3 col-sm-3 col-xs-6">
                      <a class="dashboard-card" href="manage-books.php">
                      <div class="alert alert-info back-widget-set text-center">
                        <i class="fa fa-book fa-4x"></i>
                        <h3><?php echo htmlentities($listdbooks);?> </h3>
                        Books Listed
                      </div>
                      </a>
                    </div>
             
                    <div class="col-md-3 col-sm-3 col-xs-6">
                      <a class="dashboard-card" href="manage-issued-books.php">
                      <div class="alert alert-success back-widget-set text-center">
                        <i class="fa fa-bars fa-4x"></i>
                        <h3><?php echo htmlentities($issuedbooks);?> </h3>
                        Times Book Issued
                      </div>
                      </a>
                    </div>

                    <div class="col-md-3 col-sm-3 col-xs-6">
                      <a class="dashboard-card" href="manage-categories.php">
                      <div class="alert alert-primary back-widget-set text-center">
                        <i class="fa fa-list fa-4x"></i>
                        <h3><?php echo htmlentities($categories);?></h3>
                       Listed Categories
                      </div>
                      </a>
                    </div>

        </div>
    </div>
</div>

<?php include('includes/footer.php');?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
<?php } ?>
