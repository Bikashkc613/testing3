<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0){   
    header('location:index.php');
    exit();
}
$sid = $_SESSION['stdid'];
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Your Reservations</title>
<link href="assets/css/bootstrap.css" rel="stylesheet" />
<link href="assets/css/font-awesome.css" rel="stylesheet" />
<link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php');?>

<div class="content-wrapper">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h4 class="page-head-line">Your Reservations</h4>
        <div class="panel panel-default">
          <div class="panel-heading">List</div>
          <div class="panel-body">
            <div class="table-responsive">
              <table class="table table-striped table-bordered table-hover">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Book</th>
                    <th>Issue Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
<?php
$sql = "SELECT b.BookName, ibd.IssuesDate, ibd.RetrunStatus 
        FROM tblissuedbookdetails ibd
        JOIN tblbooks b ON b.id = ibd.BookId
        WHERE ibd.StudentID = :sid";
$query = $dbh->prepare($sql);
$query->bindParam(':sid', $sid, PDO::PARAM_STR);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0){
    foreach($results as $row){
        echo '<tr>';
        echo '<td>'.htmlentities($cnt).'</td>';
        echo '<td>'.htmlentities($row->BookName).'</td>';
        echo '<td>'.htmlentities($row->IssuesDate).'</td>';
        $status = (isset($row->RetrunStatus) && intval($row->RetrunStatus)==1) ? 'Returned' : 'Active';
        echo '<td>'.htmlentities($status).'</td>';
        echo '</tr>';
        $cnt++;
    }
} else {
    echo '<tr><td colspan="4">No reservations found</td></tr>';
}
?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php');?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
</body>
</html>
