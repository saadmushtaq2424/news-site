<?php 
    include "header.php";
    include "config.php";

if($_SESSION["user_role"] == 0){
  
          $post_id = $_GET['id'];

          $sql2 = "SELECT author FROM  post WHERE post.post_id = {$post_id}";

          $result2 = mysqli_query($conn, $sql2) or die("Query Failed.");

          $row2 = mysqli_fetch_assoc($result2);

          if($row2['author'] != $_SESSION["user_id"]){
               header("Location: {$hostname}/admin/post.php");
               exit;
          }
        }

?>
<div id="admin-content">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1 class="admin-heading">Update Post</h1>
      </div>
      <div class="col-md-offset-3 col-md-6">
        <!-- Form for show edit -->   
        <?php   
          $post_id = $_GET['id'];

          $sql = "SELECT post.post_id, post.title, post.description, category.category_name, post.post_img, post.category 
                  FROM post 
                  LEFT JOIN category ON post.category = category.category_id
                  LEFT JOIN user ON post.author = user.user_id 
                  WHERE post.post_id = {$post_id}";

          $result = mysqli_query($conn, $sql) or die("Query Failed.");

          if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
        ?>
        <form action="save-update-post.php" method="POST" enctype="multipart/form-data" autocomplete="off">
          <div class="form-group">
            <input type="hidden" name="post_id" class="form-control" value="<?php echo $row['post_id']; ?>">
          </div>
          <div class="form-group">
            <label for="exampleInputTitle">Title</label>
            <input type="text" name="post_title" class="form-control" id="exampleInputTitle" value="<?php echo $row['title']; ?>">
          </div>
          <div class="form-group">
            <label for="exampleInputDescription">Description</label>
            <textarea name="postdesc" class="form-control" rows="5" required><?php echo htmlspecialchars($row['description']); ?></textarea>
          </div>
          <div class="form-group">
            <label for="exampleInputCategory">Category</label>
            <select class="form-control" name="category" required>
              <option disabled>Select Category</option>
              <?php 
                $sql1 = "SELECT * FROM category";
                $result1 = mysqli_query($conn, $sql1) or die("Query Failed.");
                if(mysqli_num_rows($result1) > 0){
                  while($row1 = mysqli_fetch_assoc($result1)){
                    $selected = ($row['category'] == $row1['category_id']) ? "selected" : "";
                    echo "<option {$selected} value='{$row1['category_id']}'>{$row1['category_name']}</option>";
                  }
                }
              ?>
            </select>
            <input type="hidden" name="old_category" value="<?php echo $row['category']; ?>">
          </div>
          <div class="form-group">
            <label for="">Post image</label>
            <input type="file" name="new-image">
            <img src="upload/<?php echo $row['post_img']; ?>" height="150px">
            <input type="hidden" name="old-image" value="<?php echo $row['post_img']; ?>">
          </div>
          <input type="submit" name="submit" class="btn btn-primary" value="Update" />
        </form>
        <?php 
            }
          } else {
            echo "<h3>Result Not Found</h3>";
          }
        ?>
      </div>
    </div>
  </div>
</div>
<?php include "footer.php"; ?>
