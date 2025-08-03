<?php include "includes/header.php"; ?>
<?php include "includes/db.php"; ?>

<body style="background-color:black; ">

    <!-- Navigation -->
    <?php include "includes/navigation.php"; ?>

    <!-- Page Content -->
    <div class="container">

        <div class="row">

            <!-- Blog Entries Column -->
            <div class="col-md-8">

              <?php
              if(isset($_GET['p_id'])){
                $the_post_id = $_GET['p_id'];
                   }
                
              $query = "SELECT * FROM posts WHERE post_id = $the_post_id ";
              $select_all_posts_query = mysqli_query($connection,$query);
   
              while($row = mysqli_fetch_assoc($select_all_posts_query)) {
              
              $post_title = $row['post_title'];
              $post_author = $row['post_auther'];
              $post_date = $row['post_date'];
              $post_image = $row['post_image'];
              $post_content = substr($row['post_content'],0,400); 
   
               ?>
   
                 <!-- First Blog Post -->
                
                <h2>
                    <a style="color:#F08080;" href="post.php?p_id=<?php echo $post_id; ?>"><?php echo $post_title ?></a>
                </h2>
                <p class="lead" style="color:gray; ">
                    by <a style="color:#F08080;"href="index.php"><?php echo $post_author ?></a>
                </p>
                <p style="color:gray;"><span class="glyphicon glyphicon-time"></span> <?php echo $post_date ?></p>
                <hr>
                <img class="img-responsive" src="images/<?php echo $post_image;?>" alt="">
                <hr>
                <p style="color:#fdedec;"><?php echo $post_content ?></p>
                <!--<a class="btn btn-dark" style="color:#F08080;" href="">Read More <span class="glyphicon glyphicon-chevron-right"></span></a> -->

                <hr>
            <?php } ?>
            
             <!-- Blog Comments -->
             <?php 
             if (isset($_POST['create_comment'])){
              $the_post_id = $_GET['p_id'];
              $comment_auther = $_POST['comment_auther'];
              $comment_email = $_POST['comment_email'];
              $comment_content = $_POST['comment_content'];
               $query = "INSERT INTO comments (comment_post_id, comment_auther, comment_email, comment_content, comment_status,comment_date)";
               $query .= "VALUES ($the_post_id ,'{$comment_auther}', '{$comment_email}', '{$comment_content }', 'unapproved',now())";
               $create_comment_query = mysqli_query($connection, $query);
              if (!$create_comment_query) {
               die('QUERY FAILED' . mysqli_error($connection));
                 }

                 $query ="UPDATE posts SET post_comment_count = post_comment_count +1 ";
                $query .="WHERE post_id = $the_post_id "; 
                $update_comment_count = mysqli_query($connection,$query);

                 }
                   ?>

                <!-- Comments Form -->
                <div class="well" style="background-color:#1f1f1f    ; ">
                    <h4 style="color:#F08080;" >Leave a Comment:</h4>
                    <form action="" method="post" role="form">
                       
                          <div class="form-group">
                        <label for="Auther" style="color:#F08080;">Auther</label>
                        <input type="text" name="comment_auther" class="form-control" name="comment_auther">
                    </div>
                    <div class="form-group">
                        <label for="Author" style="color:#F08080;">Email</label>
                        <input type="email" name="comment_email" class="form-control" name="comment_email">
                    </div>
                    <div class="form-group">
                        <label for="comment" style="color:#F08080;">Your Comment</label>
                        <textarea name="comment_content" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" name="create_comment" class="btn btn-dark" style="color:#F08080;">Submit</button>

                    </form>
                </div>

                <hr>

                <!-- Posted Comments -->
                <?php 
                $query = "SELECT * FROM comments WHERE comment_post_id = {$the_post_id} ";
                $query .= "AND comment_status = 'approved' ";
                $query .= "ORDER BY comment_id DESC ";
                $select_comment_query = mysqli_query($connection, $query);
               if(!$select_comment_query) {
                die('Query Failed' . mysqli_error($connection));
                   }
               while ($row = mysqli_fetch_array($select_comment_query)) {
              $comment_date   = $row['comment_date']; 
              $comment_content= $row['comment_content'];
               $comment_auther = $row['comment_auther'];
                         ?>

                <!-- Comment -->
                <div class="media" >
                    <a class="pull-left" href="#">
                        <img class="media-object" src="http://placehold.it/64x64" alt="">
                    </a>
                    <div class="media-body">
                    <h4 class="media-heading" style="color:#f5b7b1;"><?php echo $comment_auther;   ?>
                            <small style="color:#gray;"><?php echo $comment_date;   ?></small>
                        </h4>
                        <p style="color:#fdedec;"><?php echo $comment_content;   ?><p>
                    </div>
                  </div> 

                  <?php } ?>
                
                 
                

            </div>

            <!-- Blog Sidebar Widgets Column -->
            <?php include "includes/sidebar.php"; ?>

        </div>
        <!-- /.row -->

        <hr>

        <!-- Footer -->
        <?php include "includes/footer.php"; ?>

    <!-- /.container -->

    <!-- jQuery -->
    <script src="js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>

</body>

</html>
