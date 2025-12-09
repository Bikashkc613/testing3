<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
{   
    header('location:index.php');
    exit();
}
else{ 
if(isset($_GET['del']))
{
    $id=intval($_GET['del']);
    $sql = "DELETE FROM tblbooks WHERE id=:id";
    $query = $dbh->prepare($sql);
    $query -> bindParam(':id',$id, PDO::PARAM_INT);
    $query -> execute();
    $_SESSION['delmsg']="Book deleted successfully";
    header('location:manage-books.php');
    exit();
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="utf-8" />
  <title>Manage Books</title>
  <link href="assets/css/bootstrap.css" rel="stylesheet" />
  <link href="assets/css/font-awesome.css" rel="stylesheet" />
  <link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php');?>
<?php include('includes/sidebar.php');?>

<div class="content-wrapper">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h4 class="page-head-line">Manage Books</h4>
        <?php if(isset($_SESSION['delmsg'])){ ?>
          <div class="alert alert-success"><?php echo htmlentities($_SESSION['delmsg']); $_SESSION['delmsg']=null; ?></div>
        <?php } ?>
        <div class="panel panel-default">
          <div class="panel-heading">All Books</div>
          <div class="panel-body">

            <!-- ADMIN SEARCH FORM (also available in dashboard) -->
            <form method="get" class="form-inline" style="margin-bottom:15px;">
              <div class="form-group">
                <input type="text" name="search" class="form-control" placeholder="Search by book title" value="<?php echo isset($_GET['search'])?htmlentities($_GET['search']):''; ?>" />
              </div>
              <div class="form-group" style="margin-left:8px;">
                <select name="category" class="form-control">
                  <option value="0">All Categories</option>
                  <?php
                    $cats = $dbh->prepare("SELECT id, CategoryName FROM tblcategory WHERE Status=1");
                    $cats->execute();
                    $catrows = $cats->fetchAll(PDO::FETCH_OBJ);
                    foreach($catrows as $c){
                      $sel = (isset($_GET['category']) && intval($_GET['category']) === intval($c->id)) ? ' selected' : '';
                      echo '<option value="'.intval($c->id).'"'.$sel.'>'.htmlentities($c->CategoryName).'</option>';
                    }
                  ?>
                </select>
              </div>
              <button type="submit" class="btn btn-primary" style="margin-left:8px;">Search</button>
              <a href="manage-books.php" class="btn btn-default" style="margin-left:6px;">Reset</a>
            </form>

            <div class="table-responsive">
              <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Book Name</th>
                    <th>Category</th>
                    <th>ISBN</th>
                    <th>Price</th>
                    <th>Total Copies</th>
                    <th>Available</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
<?php 
// Filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$catFilter = isset($_GET['category']) ? intval($_GET['category']) : 0;

$filterWhere = '';
if($search !== ''){
    $filterWhere .= " WHERE tblbooks.BookName LIKE :search";
}
if($catFilter > 0){
    if($filterWhere === ''){
        $filterWhere .= " WHERE tblbooks.CatId = :cat";
    } else {
        $filterWhere .= " AND tblbooks.CatId = :cat";
    }
}

$sql = "SELECT tblbooks.id as bookid, tblbooks.BookName, tblcategory.CategoryName, 
               tblbooks.ISBNNumber, tblbooks.BookPrice, 
               IFNULL(tblbooks.total_copies,1) AS total_copies,
               IFNULL(tblbooks.available_copies,1) AS available_copies
        FROM tblbooks 
        LEFT JOIN tblcategory ON tblcategory.id = tblbooks.CatId" . $filterWhere;
$query = $dbh -> prepare($sql);
if($search !== ''){ $like = "%".$search."%"; $query->bindParam(':search', $like, PDO::PARAM_STR); }
if($catFilter > 0){ $query->bindParam(':cat', $catFilter, PDO::PARAM_INT); }
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               
?>
<tr class="odd gradeX">
    <td class="center"><?php echo htmlentities($cnt);?></td>
    <td class="center"><?php echo htmlentities($result->BookName);?></td>
    <td class="center"><?php echo htmlentities($result->CategoryName);?></td>
    <td class="center"><?php echo htmlentities($result->ISBNNumber);?></td>
    <td class="center"><?php echo htmlentities($result->BookPrice);?></td>
    <td class="center"><?php echo htmlentities($result->total_copies);?></td>
    <td class="center"><?php echo htmlentities($result->available_copies);?></td>
    <td class="center">
        <a href="edit-book.php?bookid=<?php echo intval($result->bookid);?>" class="btn btn-info">Edit</a>
        <a href="manage-books.php?del=<?php echo intval($result->bookid);?>" onclick="return confirm('Are you sure you want to delete this book?');" class="btn btn-danger">Delete</a>
    </td>
</tr>
<?php $cnt++; } } else { echo '<tr><td colspan="8">No books found</td></tr>'; } ?>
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
<script src="assets/js/custom.js"></script>
</body>
</html>
<?php } ?>
