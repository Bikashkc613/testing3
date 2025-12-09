<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

if(isset($_POST['update']))
{
    $bookname=$_POST['bookname'];
    $category=$_POST['category'];
    // Author removed: we store NULL into AuthorId (preserve schema)
    $isbn=$_POST['isbn'];
    $price=$_POST['price'];
    $bookid=intval($_POST['bookid']);

    $sql="UPDATE tblbooks SET BookName=:bookname,CatId=:category,AuthorId=NULL,ISBNNumber=:isbn,BookPrice=:price WHERE id=:bookid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bookname',$bookname,PDO::PARAM_STR);
    $query->bindParam(':category',$category,PDO::PARAM_STR);
    $query->bindParam(':isbn',$isbn,PDO::PARAM_STR);
    $query->bindParam(':price',$price,PDO::PARAM_STR);
    $query->bindParam(':bookid',$bookid,PDO::PARAM_INT);
    $query->execute();
    $_SESSION['msg']="Book info updated successfully";
    header('location:manage-books.php');
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Edit Book</title>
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
        <h4 class="page-head-line">Edit Book</h4>
        <div class="panel panel-default">
          <div class="panel-heading">Edit Book Info</div>
          <div class="panel-body">
            <?php 
                if(isset($_GET['bookid']) && intval($_GET['bookid'])>0){
                    $bookid=intval($_GET['bookid']);
                    $sql = "SELECT * FROM tblbooks WHERE id=:bookid";
                    $query = $dbh -> prepare($sql);
                    $query->bindParam(':bookid',$bookid,PDO::PARAM_INT);
                    $query->execute();
                    $result=$query->fetch(PDO::FETCH_OBJ);
                }
            ?>
            <form method="post" role="form">
              <div class="form-group">
                <label>Book Name<span style="color:red;">*</span></label>
                <input class="form-control" type="text" name="bookname" value="<?php echo htmlentities($result->BookName);?>" required />
              </div>

              <div class="form-group">
                <label>Category<span style="color:red;">*</span></label>
                <select class="form-control" name="category" required="required">
                  <?php
                    $sqlc = "SELECT id, CategoryName FROM tblcategory WHERE Status=1";
                    $queryc = $dbh -> prepare($sqlc);
                    $queryc->execute();
                    $resultc=$queryc->fetchAll(PDO::FETCH_OBJ);
                    if($queryc->rowCount() > 0){
                        foreach($resultc as $res){
                          $sel = ($res->id == $result->CatId) ? ' selected' : '';
                          echo '<option value="'.htmlentities($res->id).'"'.$sel.'>'.htmlentities($res->CategoryName).'</option>';
                        }
                    }
                  ?>
                </select>
              </div>

              <!-- Author removed from edit form as requested -->

              <div class="form-group">
                <label>ISBN Number<span style="color:red;">*</span></label>
                <input class="form-control" type="text" name="isbn" value="<?php echo htmlentities($result->ISBNNumber);?>" required />
              </div>

              <div class="form-group">
                <label>Price<span style="color:red;">*</span></label>
                <input class="form-control" type="text" name="price" value="<?php echo htmlentities($result->BookPrice);?>" required />
              </div>

              <input type="hidden" name="bookid" value="<?php echo intval($result->id);?>" />
              <button type="submit" name="update" class="btn btn-info">Update </button>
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
