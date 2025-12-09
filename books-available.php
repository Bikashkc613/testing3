<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0){   
    header('location:index.php');
    exit();
}

$sid = $_SESSION['stdid'];

/* Reserve handling */
if(isset($_GET['reserve'])){
    $bookid = intval($_GET['reserve']);
    $studentid = $sid;

    try{
        $dbh->beginTransaction();

        $sel = $dbh->prepare("SELECT available_copies FROM tblbooks WHERE id=:bid FOR UPDATE");
        $sel->bindParam(':bid',$bookid,PDO::PARAM_INT);
        $sel->execute();
        $bookRow = $sel->fetch(PDO::FETCH_OBJ);
        if(!$bookRow || intval($bookRow->available_copies) <= 0){
            $dbh->rollBack();
            $_SESSION['error'] = "No copies available to reserve.";
            header('location:books-available.php');
            exit();
        }

        // Insert reservation
        $ins = $dbh->prepare("INSERT INTO tblissuedbookdetails(BookId, StudentID, IssuesDate, RetrunStatus) VALUES(:bid, :sid, NOW(), 0)");
        $ins->bindParam(':bid',$bookid,PDO::PARAM_INT);
        $ins->bindParam(':sid',$studentid,PDO::PARAM_STR);
        $ins->execute();

        // Decrement available copies
        $upd = $dbh->prepare("UPDATE tblbooks SET available_copies = available_copies - 1 WHERE id = :bid AND available_copies > 0");
        $upd->bindParam(':bid', $bookid, PDO::PARAM_INT);
        $upd->execute();

        $dbh->commit();
        $_SESSION['msg'] = "Book reserved successfully.";
        header('location:books-available.php');
        exit();
    } catch(Exception $e) {
        try { $dbh->rollBack(); } catch(Exception $ee) {}
        $_SESSION['error'] = "Failed to reserve book. Please try again.";
        header('location:books-available.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="utf-8" />
  <title>Available Books</title>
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
        <h4 class="page-head-line">Available Books</h4>
        <?php if(isset($_SESSION['msg'])){ ?>
          <div class="alert alert-success"><?php echo htmlentities($_SESSION['msg']); $_SESSION['msg']=null; ?></div>
        <?php } if(isset($_SESSION['error'])){ ?>
          <div class="alert alert-danger"><?php echo htmlentities($_SESSION['error']); $_SESSION['error']=null; ?></div>
        <?php } ?>

        <!-- Search form (also reachable from student dashboard) -->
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
          <a href="books-available.php" class="btn btn-default" style="margin-left:6px;">Reset</a>
        </form>

        <div class="panel panel-default">
          <div class="panel-body">
            <div class="table-responsive">
              <table class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Book Name</th>
                    <th>Category</th>
                    <th>Available</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
<?php
// Build filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$catFilter = isset($_GET['category']) ? intval($_GET['category']) : 0;

$filterWhere = '';
$params = array();

if($search !== ''){
    $filterWhere .= " WHERE tblbooks.BookName LIKE :search";
    $params[':search'] = "%".$search."%";
}
if($catFilter > 0){
    if($filterWhere === ''){
        $filterWhere .= " WHERE tblbooks.CatId = :cat";
    } else {
        $filterWhere .= " AND tblbooks.CatId = :cat";
    }
    $params[':cat'] = $catFilter;
}

$sql = "SELECT tblbooks.id, tblbooks.BookName, tblcategory.CategoryName,
               IFNULL(tblbooks.available_copies,1) AS available_copies
        FROM tblbooks
        LEFT JOIN tblcategory ON tblcategory.id = tblbooks.CatId" . $filterWhere;
$query = $dbh->prepare($sql);
foreach($params as $k=>$v){
    if($k==':cat') $query->bindValue($k, intval($v), PDO::PARAM_INT);
    else $query->bindValue($k, $v, PDO::PARAM_STR);
}
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0){
    foreach($results as $row){
        echo '<tr>';
        echo '<td>'.intval($cnt).'</td>';
        echo '<td>'.htmlentities($row->BookName).'</td>';
        echo '<td>'.htmlentities($row->CategoryName).'</td>';
        echo '<td>'.intval($row->available_copies).'</td>';
        echo '<td>';
        if(intval($row->available_copies) <= 0){
            echo '<button class="btn btn-danger" disabled>No Copies</button>';
        } else {
            echo '<a href="books-available.php?reserve='.intval($row->id).'" class="btn btn-primary">Reserve</a>';
        }
        echo '</td>';
        echo '</tr>';
        $cnt++;
    }
} else {
    echo '<tr><td colspan="5">No books found</td></tr>';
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
<script src="assets/js/custom.js"></script>
</body>
</html>
