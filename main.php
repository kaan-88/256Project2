<?php
  session_start() ;
  require "userdb.php" ;
  // check if the user authenticated before
  if( !validSession()) {
      header("Location: index.php?error") ; // redirect to login page
      exit ; 
  }
 
  $userData = $_SESSION["user"] ;
  $image = '';
  $counter = 0;
  $x = 0;
  $likeCount = 0;
//   $userData = getUser($token) ;
 // Replace 'image_url' with the actual column name for the image URL
 if ( isset($_POST["post"])) {
    // csrf protection
    $target_dir = "images/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $error["image"] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    }
    $image = $_FILES["image"]["name"];
    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    
     $message = $_POST["message"];
     
     $stmt = $db->prepare("INSERT INTO content (postsender_id, textcontent, imagecontent) VALUES (?,?,?)") ;   
     $stmt->execute([$_SESSION['user']['id'], $message,$image]) ;
      
}
$contentx = [];
$rs = $db->prepare("select c.id, a.name, c.textcontent,c.imagecontent, c.likec from content as c, auth as a where a.id = c.postsender_id order by id desc") ;
$rs->execute() ;
foreach( $rs as $msg) :
    $contentx[] = $msg;
    



foreach ($contentx as $row) {
   
}

endforeach;
 // Assume this array contains the image data retrieved from the database

// Pagination variables
$perPage = 10; // Number of images to display per page
$page = isset($_GET['page']) ? $_GET['page'] : 1; // Current page number
$totalPages = ceil(count($contentx) / $perPage); // Total number of pages

// Calculate the starting and ending index of the images to display on the current page
$startIndex = ($page - 1) * $perPage;
$endIndex = $startIndex + $perPage;
$currentImages = array_slice($contentx, $startIndex, $perPage);

// Display the images for the current page using foreach loop
foreach ($currentImages as $rowss) {
    // Display the image
    
    
}
$countt = count($currentImages);

// Display the "Next" button if there are more pages
// if ($page < $totalPages) {
//     $nextPage = $page + 1;
//     echo "<a href='?page=$nextPage'>Next</a>";
// }

if( isset($_POST["next"])) {
    $counter;
}

if (isset($_POST["likebt"])){
    
     $stmt = $db->prepare("SELECT * FROM content");
     $stmt->execute();
     $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $likec = $_POST["likec"];
    $postidd = $_POST["postidid"];
    
    

    $likec = $likec + 1;

    // $selectQuery = "SELECT likec FROM content WHERE id = :id";
    // $stmt = $pdo->prepare($selectQuery);
    // $stmt->bindParam(':id', $postidd, PDO::PARAM_INT);
    // $stmt->execute();
    // $columnValue = $stmt->fetchColumn();
    

    // // Update the column value for the specific ID
    // $updateQuery = "UPDATE content SET likec = :newValue WHERE id = :id";
    // $stmt = $pdo->prepare($updateQuery);
    // $stmt->bindParam(':newValue', $likecc, PDO::PARAM_STR);
    // $stmt->bindParam(':id', $postidd, PDO::PARAM_INT);
    // $stmt->execute();

    


    $query = "UPDATE content SET likec = ? WHERE id = ?";
    $stmt = $db->prepare($query);
          
            // Bind the parameter and execute the query
    $stmt->execute([$likec,$postidd]);
    header("Location: main.php");
    exit();

}
  

 
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialBook</title>
    <link rel="stylesheet" href="style3.css">
    <script src="https://kit.fontawesome.com/c4254e24a8.js" crossorigin="anonymous"></script>
</head>
<body>
    
    <nav>
        <div class="nav-left">
          <a href="index.html"><img src="images/logo2.png" class="logo"></a>
        <ul>
           
            <li><img src="images/notification.png"></li>
            <li><img src="images/inbox.png"></li>
            <li><img src="images/video.png"></li>
        </ul>
        </div>
        
        <div class="nav-right">
            <div class="search-box">
                <!-- <img src="images/search.png">
                <input type="text" placeholder="Search"> -->
            </div>
            <div class="nav-user-icon online" onclick="settingsMenuToggle()">
                <img src="images/<?= $userData["image"] ?>">
            </div>
            
        </div>
        <!-- ------dropdown-settings-menu--------- -->
        <div class="settings-menu">
            <div id="dark-btn">
                <span></span>
            </div>
            <div class="settings-menu-inner">
                <div class="user-profile">
                    <img src="images/<?= $userData["image"] ?>">
                    <div>
                        <p><?= $userData["name"] ?> <?= $userData["surname"] ?></p>
                        <a href="profile.php">See your profile</a>
                    </div>
                </div>
                <hr>
                <!-- <div class="user-profile">
                    <img src="images/feedback.png">
                    <div>
                        <p>Give Feedback</p>
                        <a href="">Help us improve the new deisgn</a>
                    </div>
                </div>
                <hr>
                <div class="settings-links">
                    <img src="images/setting.png" class="settings-icon">
                    <a href="">Settings & Privacy <img src="images/arrow.png" width="10px"></a>
                </div>
                <div class="settings-links">
                    <img src="images/help.png" class="settings-icon">
                    <a href="">Help & Support <img src="images/arrow.png" width="10px"></a>
                </div>
                <div class="settings-links">
                    <img src="images/display.png" class="settings-icon">
                    <a href="">Display & Accessibility <img src="images/arrow.png" width="10px"></a>
                </div> -->
                <div class="settings-links">
                    <img src="images/logout.png" class="settings-icon">
                    <a href="logout.php">Logout <img src="images/arrow.png" width="10px"></a>
                </div>
            </div>
            
        </div>
    </nav>
    <div class="container">
       <div class="left-sidebar">
           <div class="imp-links">
               <a href="#"><img src="images/news.png"> Latest News</a>
               <a href="#"><img src="images/friends.png"> Friends</a>
               <a href="#"><img src="images/group.png"> Groups</a>
               <a href="#"><img src="images/marketplace.png"> Marketplace</a>
               <a href="#"><img src="images/watch.png"> Watch</a>
               <a href="#">See More</a>
           </div>
           <div class="shortcut-links">
            <p>Your Shortcuts</p>
            <a href="#"><img src="images/shortcut-1.png"> Web Developers</a>
            <a href="#"><img src="images/shortcut-2.png"> Web Design Course</a>
            <a href="#"><img src="images/shortcut-3.png"> Full Stack Development</a>
            <a href="#"><img src="images/shortcut-4.png"> Website Experts</a>
            
        </div>
       </div>
<!----------------- middle content--------- -->
       <div class="main-content">
        <!-- <div class="story-gallery">
            <div class="story story1">
                <img src="images/upload.png">
                <p>Post Story</p>
            </div>
            <div class="story story2">
                <img src="images/member-1.png">
                <p>Alison</p>
            </div>
            <div class="story story3">
                <img src="images/member-2.png">
                <p>Jackson</p>
            </div>
            <div class="story story4">
                <img src="images/member-3.png">
                <p>Samona</p>
            </div>
            <div class="story story5">
                <img src="images/member-4.png">
                <p>John Doe</p>
            </div>
        </div> -->

        <div class="write-post-container">
            <div class="user-profile">
                <img src="images/<?= $userData["image"] ?>">
                <div>
                    <p><?= $userData["name"] ?> <?= $userData["surname"] ?></p>
                    <small>Public <i class="fas fa-caret-down"></i></small>
                </div>
            </div>

            <div class="post-input-container">
                <form method="post" enctype="multipart/form-data">
                    <textarea name ="message" rows="3" placeholder="What's on your mind, <?= $userData["name"] ?>"></textarea>
                    <div class="add-post-links">
                        <button name="post" type="submit">Post</button>
                        
                        <input type="file" name="image">
                        <a href="#" name="visual"><img src="images/photo.png"> Photo/Video</a>
                        
                    </div>
                </form>
            </div>

        </div>
        <?php
            $rs = $db->prepare("select c.id, a.name, c.textcontent,c.imagecontent from content as c, auth as a where a.id = c.postsender_id order by id desc") ;
            $rs->execute() ;
        //     foreach( $rs as $msg) :
        //         $img =$msg["imagecontent"];
        //         $counter = $counter + 1;
        //         // if($counter % 10 == 1 and $counter != 1){
        //         //     break;
        //         // }
        //         if ($counter <= $counter % 10 == 1 and $counter != 1) {
        //             continue; // Skip the loop iterations until the 10th element
        //         }
            
        while ($x < count($currentImages)) {
            foreach ($currentImages as $rowss) {
                $imeg = $rowss['imagecontent'];
                $postidd = $rowss['id'];
                $likecc = $rowss['likec'];
                 // Initialize like count to 0 for each post
        ?>
                <div class="post-container">
                    <div class="post-row">
                        <div class="user-profile">
                            <li class="collection-item avatar">
                                <span class="user"><?= htmlspecialchars($rowss["name"]) ?></span>
                                <p><?= htmlspecialchars($rowss["textcontent"]) ?></p>
                                <div class="secondary-content">
                                    <a href="delete.php?id=<?= $msg["id"] ?>"><i class="material-icons">delete</i></a>
                                </div>
                            </li>
                        </div>
                        <a href="#"><i class="fas fa-ellipsis-v"></i></a>
                    </div>
                    <?php if ($imeg != '') { ?>
                        <img src="images/<?= $imeg ?>" class="post-img">
                    <?php } ?>
                    <div class="post-row">
                        <div class="activity-icons">
                            <div>
                                <!-- <img src="images/like-blue.png"> -->
                                <form method="post" action="main.php">
                                    <button name = "likebt" type="submit" value = "like">Like</button>
                                    <input name="likec" type = "hidden" value="<?php echo $likecc ?>">
                                    <input name="postidid" type = "hidden" value="<?php echo $postidd ?>">
                                    <?php echo $likecc; ?>
                                 </form>
                            </div>
                        </div>
                        <div class="post-profile-icon">
                            <img src="images/<?= $userData["image"] ?>"> <i class="fas fa-caret-down"></i>
                        </div>
                    </div>
                </div>
        <?php
                $x = $x + 1;
            }
        }
        ?>
          </ul>
          <div>
              <?php 
                if ($page < $totalPages) {
                    $nextPage = $page + 1;
                    echo "<a href='?page=$nextPage'>Next</a>";
                }
              ?>
              <?php 
                if ($page >= $totalPages and $page>1) {
                    $nextPage = $page - 1;
                    echo "<a href='?page=$nextPage'>Previous</a>";
                }
              ?>

                <!-- <button name = "next" type = "submit">Next<button> -->
            </div>

        </div>
            
        
        
<!-- ----------right sidebar----------- -->
       <div class="right-sidebar">
           <div class="sidebar-title">
               <h4>Events</h4>
               <a href="#">See All</a>
           </div>

           <div class="event">
               <div class="event-left">
                    <h3>18</h3>
                    <span>March</span>
               </div>
               <div class="event-right">
                   <h4>Social Media</h4>
                   <p><i class="fas fa-map-marker-alt"></i> Willson Tech Park</p>
                   <a href="#">More Info</a>
               </div>
           </div>
           <div class="event">
            <div class="event-left">
                 <h3>22</h3>
                 <span>March</span>
            </div>
            <div class="event-right">
                <h4>Mobile Marketing</h4>
                <p><i class="fas fa-map-marker-alt"></i> Willson Tech Park</p>
                <a href="#">More Info</a>
            </div>
        </div>

        <div class="sidebar-title">
            <h4>Advertisement</h4>
            <a href="#">Close</a>
        </div>

        <img src="images/advertisement.png" class="sidebar-ad">

        <div class="sidebar-title">
            <h4>Conversation</h4>
            <a href="#">Hide Chat</a>
        </div>

        <div class="online-list">
            <div class="online"><img src="images/member-1.png"></div>
            <p>Alison Mina</p>
        </div>
        <div class="online-list">
            <div class="online"><img src="images/member-2.png"></div>
            <p>Jackson Aston</p>
        </div>
        <div class="online-list">
            <div class="online"><img src="images/member-3.png"></div>
            <p>Samona Rose</p>
        </div>
        

       </div>
    </div>
    <div class="footer">
        <p>Copyright 2021 - Easy Tutorials YouTube Channel</p>
    </div>

    <script src="script.js"></script>
</body>
</html>





<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Page</title>
</head>
<body>
    <h1>Dashboard</h1>
    <h3>Welcome <?= $userData["name"] ?></h3>
    <div>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html> -->