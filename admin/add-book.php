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

if(isset($_POST['add']))
{
    $bookname = trim($_POST['bookname']);
    $category = intval($_POST['category']);
    // Author removed: set AuthorId to NULL by inserting NULL into DB (DB column preserved)
    $isbn = trim($_POST['isbn']);
    $price = trim($_POST['price']);
    $total_copies = intval($_POST['total_copies']);
    if($total_copies < 1) $total_copies = 1;

    $sql="INSERT INTO tblbooks(BookName,CatId,AuthorId,ISBNNumber,BookPrice,total_copies,available_copies) 
          VALUES(:bookname,:category,NULL,:isbn,:price,:total_copies,:available_copies)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bookname',$bookname,PDO::PARAM_STR);
    $query->bindParam(':category',$category,PDO::PARAM_INT);
    $query->bindParam(':isbn',$isbn,PDO::PARAM_STR);
    $query->bindParam(':price',$price,PDO::PARAM_STR);
    $query->bindParam(':total_copies',$total_copies,PDO::PARAM_INT);
    $query->bindParam(':available_copies',$total_copies,PDO::PARAM_INT);
    $query->execute();

    $_SESSION['msg']="Book Added successfully";
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Admin | Add Book</title>
<link href="assets/css/bootstrap.css" rel="stylesheet" />
<link href="assets/css/font-awesome.css" rel="stylesheet" />
<link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php');?>
<?php include('includes/menubar.php');?>
<div class="content-wrapper">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h4 class="page-head-line">Add Book</h4>
        <div class="panel panel-default">
          <div class="panel-heading">Book Info</div>
          <div class="panel-body">
            <form method="post" role="form">
              <div class="form-group">
                <label>Book Name<span style="color:red;">*</span></label>
                <input class="form-control" type="text" name="bookname" autocomplete="off" required />
              </div>

              <div class="form-group">
                <label>Category<span style="color:red;">*</span></label>
                <select class="form-control" name="category" required="required">
                  <?php
                    $sql = "SELECT id, CategoryName FROM tblcategory WHERE Status=1";
                    $query = $dbh -> prepare($sql);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                    if($query->rowCount() > 0){
                        foreach($results as $result){
                          echo '<option value="'.htmlentities($result->id).'">'.htmlentities($result->CategoryName).'</option>';
                        }
                    }
                  ?>
                </select>
              </div>

              <!-- Author input removed as requested -->

              <div class="form-group">
                <label>ISBN Number<span style="color:red;">*</span></label>
                <input class="form-control" type="text" name="isbn" required="required" autocomplete="off" />
              </div>

              <div class="form-group">
                <label>Price<span style="color:red;">*</span></label>
                <input class="form-control" type="text" name="price" autocomplete="off" required="required" />
              </div>

              <div class="form-group">
                <label>Total Copies<span style="color:red;">*</span></label>
                <input class="form-control" type="number" name="total_copies" min="1" value="1" required />
              </div>

              <button type="submit" name="add" class="btn btn-primary">Add </button>
            </form>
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
