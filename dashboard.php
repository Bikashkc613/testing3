<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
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
    <title>Online Library Management System | User Dash Board</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->
<div class="content-wrapper">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h4 class="header-line">USER DASHBOARD</h4>
      </div>
    </div>

    <!-- Student quick search: sends to books-available.php -->
    <div class="row" style="margin-bottom:15px;">
      <div class="col-md-12">
        <form method="get" action="books-available.php" class="form-inline">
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
    </div>

    <div class="row">
      <div class="col-md-3 col-sm-3 col-xs-6">
          <div class="alert alert-info back-widget-set text-center">
                <i class="fa fa-bars fa-5x"></i>
<?php 
$sid=$_SESSION['stdid'];
$sql1 ="SELECT id from tblissuedbookdetails where StudentID=:sid";
$query1 = $dbh -> prepare($sql1);
$query1->bindParam(':sid',$sid,PDO::PARAM_STR);
$query1->execute();
$results1=$query1->fetchAll(PDO::FETCH_OBJ);
$issuedbooks=$query1->rowCount();
?>

                <h3><?php echo htmlentities($issuedbooks);?> </h3>
                Book Issued
            </div>
        </div>

        <!-- Other dashboard cards (kept unchanged) -->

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
