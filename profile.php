<?php
  
  session_start() ;
  // check if the user authenticated before
  
 
  $userData = $_SESSION["user"] ;
//   $userData = getUser($token) ;
    // $query = "SELECT image_url FROM your_table_name WHERE email = 'avci@gmail.com'";
    // $result = mysqli_query($conn, $query);
    // if (mysqli_num_rows($result) == 1) {
    //     $row = mysqli_fetch_assoc($result);
        
    //     // Display the image associated with the email
    //     $imageURL = $row['image'];
    // }
    $name = '';
    $surname = '';
    $id = '';
    $list = '';
    $count = 0;
    $found = '';
    $req_id = 0;
    $deleteid = [];
    $noti = '';
    $notify = '';
    require 'userdb.php';
    $stmt = $db->prepare("SELECT * FROM friend_requests");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt2 = $db->prepare("SELECT * FROM auth");
    $stmt2->execute();
    $rows2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    $status=false;

    

    

    if (count($rows) > 0) {
        // Loop through each row and display the data
        foreach ($rows as $row) {
            // echo $row['sender_id']; echo "a";
            
            // Access the data fields using the column names
            if($row['receiver_id'] == $_SESSION['user']['id'] and $row['status'] == "pending"){
                
                $found = $row['sender_id'];
                // echo $found;
                
                $req_id = $row['id'];
                // echo $req_id;
                // echo "User found";
                $status=false;
            }
            if($row['status'] == "accepted"){
                $status=true;
            }
            // $name = $row['name'];
            // $email = $row['email'];
            // ... access other fields
    
            // Display the data
            // echo "Name: " . $name . "<br>";
            // echo "Email: " . $email . "<br>";
            // // ... display other fields
            // echo "<br>";
        }
    } 
    // if($status==true){
    //     echo "true";
    // }else{
    //     echo "false";
    // }
    
    if (count($rows2) > 0) {
        // Loop through each row and display the data
        foreach ($rows2 as $row2) {
            // Access the data fields using the column names

            if($row2['id'] == $found and $status==false){
                
                $nameofsender = $row2['name'];
            
                $snameofsender = $row2['surname'];
                $notify = 'You have a friend request from ' . $nameofsender . $snameofsender;
                // echo $notify;
            }
            
            
            
        }
    }
    if ( !empty($_POST)) {
        extract($_POST) ;
        
        
        
        if(isset($_POST['search'])){
            $error = [] ;

            $data1 = $_POST['searchTerm1'];
            $data2 = $_POST['searchTerm2'];
            $data3 = $_POST['searchTerm3'];
            
            // $stmt = $db->prepare("SELECT * FROM auth");
            // $stmt->execute();
            // $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            

            if (count($rows2) > 0) {
                // Loop through each row and display the data
                foreach ($rows2 as $row) {
                    // Access the data fields using the column names
                    if($row['name'] == $data1 and $row['surname'] == $data2){
                        $name = $data1;
                        $surname = $data2;
                        $id = $row['id'];

                        // echo "User found";
                    }
                    // $name = $row['name'];
                    // $email = $row['email'];
                    // ... access other fields
            
                    // Display the data
                    // echo "Name: " . $name . "<br>";
                    // echo "Email: " . $email . "<br>";
                    // // ... display other fields
                    // echo "<br>";
                }
            }

            ?>
            
       <?php }

       if(isset($_POST['send'])){
         $recipientUserId = $_POST['recipientUserId'];
         $sender_id = $_SESSION['user']['id'];
         

         $query = "INSERT INTO friend_requests (sender_id, receiver_id, status,deleterid) VALUES (?, ?,'pending',0)";
         $stmt = $db->prepare($query);

       // Bind the parameters and execute the query
         $stmt->execute([$sender_id, $recipientUserId]);
       }
       if($req_id != 0){
        if(isset($_POST['accept'])){
            
            $query = "UPDATE friend_requests SET status = 'accepted' WHERE id = ?";
            
            $stmt = $db->prepare($query);
            echo $req_id;
            // Bind the parameter and execute the query
            $stmt->execute([$req_id]);
            header("Location: profile.php");
            exit();
           }
        if(isset($_POST['decline'])){
            $query = "UPDATE friend_requests SET status = 'declined' WHERE id = ?";
            $stmt = $db->prepare($query);
          
            // Bind the parameter and execute the query
            $stmt->execute([$req_id]);
           }
       }

       if(isset($_POST['delete'])){
            foreach($rows as $row){
                echo $friendName;
                if($row['name'] == $friendName){
                    echo $row['id'];
                }
            }
       }
       


       


        

    }

    $idddd = isset($_GET["id"]) ;
    $query = "UPDATE friend_requests SET deleterid = ? WHERE sender_id = ? or receiver_id = ?";
    $stmt = $db->prepare($query);
          
            // Bind the parameter and execute the query
    $stmt->execute([$_SESSION['user']['id'],$idddd,$idddd]);
       echo $idddd;
       $deleterid = $_SESSION['user']['id'];
    
    $userId = $_SESSION['user']['id'];
    $query = "
  SELECT auth.name, auth.surname,auth.id
  FROM friend_requests
  INNER JOIN auth ON friend_requests.sender_id = auth.id or friend_requests.receiver_id = auth.id
  WHERE (friend_requests.receiver_id = :userId OR friend_requests.sender_id = :userId)
    AND friend_requests.status = 'accepted'
";



$stmt = $db->prepare($query);
$stmt->bindValue(':userId', $userId);
$stmt->execute();

// Fetch all rows as an associative array
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if any friends were found
if ($rows) {
  // Loop through each friend and display the data
  foreach ($rows as $row) {
      $deleteid[] = $row['id'];
      
    //echo $row['id'] . '<br>';
    $friendName = $row['name'];
    $friendSurname = $row['surname'];
    

    // Display the friend's name and surname as desired
    $list = $list . "<br>" . $friendName;
    $list = str_replace($_SESSION['user']['name'], '', $list);
    ?>
        <!-- <button type="submit" name="delete">Delete</button> -->
    <?php
    $count = $count + 1;
    
  }
  
}
$count = $count / 2;
// $stmt3 = $db->prepare("SELECT * FROM friend_requests");
//     $stmt3->execute();
//     $rows3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);
// foreach($rows3 as $row3){
//     echo $row3['deleterid'];
//     if((($row3['sender_id'] == $_SESSION['user']['id'] or $row3['receiver_id'] == $_SESSION['user']['id'])) and $row3['deleterid'] == $_SESSION['user']['id']){
//         echo $row3['sender_id'];
//         foreach($rows2 as $row2){
//             if($row3['deleterid'] == $row2['id']){
//                 echo $row2['id'];
                
//                 $noti = 'User ' . $row3['deleterid'] . ' removed you from the friend list';
//             }
//         }
//     //     $query = "UPDATE friend_requests SET status = 'pending' WHERE sender_id = ? or receiver_id = ? and id = ?";
//     // $stmt = $db->prepare($query);
          
//     //         // Bind the parameter and execute the query
//     // $stmt->execute([$_SESSION['user']['id'],$_SESSION['user']['id']]);
        
//     }
// }


?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile page</title>
    <link rel="stylesheet" href="style3.css">
    <script src="https://kit.fontawesome.com/c4254e24a8.js" crossorigin="anonymous"></script>
    <style>
    .search-field {
      display: none;
      
      
       /* Hide the search field by default */
    }
    #searchField{
        display: none;
    }
    .sb{
        margin-top: 3%;
        width: 90%;
        height: 50px;
        font-style: italic;
        border-radius: 0.2cm;
        border: none;
        
    }
    .sbt{
        height: 50px;
        width: 18%;
        border-radius: 0.2cm;
        background: #1876f2;
        border: none;
        color: white;
        
    }
    #send{
        display: flex;
        
        width: 80px;
    }
    .requestarea{
        display: flex;
    }
    
  </style>
</head>
<script>
function toggleSearchField() {
      var searchField = document.getElementById("searchField");
      if (searchField.style.display === "none") {
        searchField.style.display = "flex"; // Show the search field
      } else {
        searchField.style.display = "none"; // Hide the search field
      }
    }
</script>
<script>
    function showreq(){
        var send = document.getElementById("send");
        send.style.display = "block";
        
        var acc = document.getElementById("acc");
        
        acc.style.display = "none";
        
    }
</script>
<script>
    function remove(){
        var acc = document.getElementById("acc");
        acc.style.display = "none";
        var dec = document.getElementById("dec");
        dec.style.display = "none";
        var notification = document.getElementById("notification");
        notification.textContent = "none";
    }
</script>
<script>
        function updateText() {
            // Get the form input value
            // var inputValue1 = document.getElementById("inputField1").value;
            // var inputValue2 = document.getElementById("inputField2").value;

            // // Update the paragraph text with the form input value
            // document.getElementById("outputText").textContent = inputValue1 + " " + inputValue2; 
            // var send = document.getElementById("send");
            // send.style.display = "block";
            

            
        }
    </script>
<script>
    function acceptRequest(event) {
    event.preventDefault(); // Prevent page reload

  // Perform your desired actions to handle the friend request
  // ...

  // Hide the accept button
  var acc = document.getElementById('acc');
  if (acc) {
    acc.style.display = 'none';
  }
}
</script>
<body>

    
    <nav>
        <div class="nav-left">
            <a href="main.php"><img src="images/logo2.png" class="logo"></a>
        <ul>
           
            <li><img src="images/notification.png"></li>
            <li><img src="images/inbox.png"></li>
            <li><img src="images/video.png"></li>
        </ul>
        </div>
        
        <div class="nav-right">
            <!-- <div class="search-box">
                <img src="images/search.png">
                <input type="text" placeholder="Search">
            </div> -->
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
                        <p><?= $userData["name"] ?></p>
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

    <!-- ----profile page --------- -->

<div class="profile-container">
    <img src="images/cover.png" class="cover-img">
    <div class="profile-details">
        <div class="pd-left">
            <div class="pd-row">
                <img src="images/<?= $userData["image"] ?>" class="pd-image">
                <div>
                    <h3><?= $userData["name"] ?> <?= $userData["surname"] ?></h3>
                    <!-- <p>120 Friends - 20 mutual</p> -->
                    <!-- <img src="images/member-1.png">
                    <img src="images/member-2.png">
                    <img src="images/member-3.png">
                    <img src="images/member-4.png"> -->
                </div>
                
            </div>
            <br><br>
            <p id="notification"><?php echo $notify ?></p>
            <br>
            <p id="notification"><?php echo $noti ?></p>
            <br>
            <form method="post" action="">
                <button id="acc" name="accept" class = 'sbt' type="submit">Accept</button>
                <button id="dec" name ="decline" class = 'sbt' type="submit" onclick="remove()">Decline</button>
            </form>
        </div>
        <div class="pd-right">

            <button type="button" onclick="toggleSearchField()"><img src="images/add-friends.png">Friend</button>
            <button type="button"><img src="images/message.png"> Message</button>
            <br>
            <form method="post" action="?">
                <input type = "hidden" name="recipientUserId" value="<?php echo $id ?>">
                <button id="send" type="submit" class="sbt" name="send" style = "margin-top: 20px">Send Request</button>
            </form>
            <img src="images/more.png" onclick="remove()">
        </div>
    </div>
    <div id="searchField" class="search-field">
    <form action="?" method="post">
      <input id="inputField1" class="sb"type="text" name="searchTerm1" placeholder="Enter Name">
      <input id="inputField2" class="sb"type="text" name="searchTerm2" placeholder="Enter Surname">
      <input id="inputField" class="sb"type="text" name="searchTerm3" placeholder="Enter Email">
      <button type="submit" class="sbt" name="search" onclick="showreq()" style="width: 90%">Search</button>
    </form>
  </div>
  <div class="requestarea" id="requestarea">
  <p id="outputText" style = "font-size: 30px;margin-top: 20px"><?php echo $name . ' ' . $surname ?></p>
        
  </div>

    <div class="profile-info">
        <div class="info-col">

            <!-- <div class="profile-intro">
                <h3>Intro</h3>
                <p class="intro-text">Believe in yourself and you can do unbelievable things. <img src="images/feeling.png"></p>
                <hr>
                <ul>
                    <li><img src="images/profile-job.png"> Director at 99media Ltd</li>
                    <li><img src="images/profile-study.png"> Studied at Amity University</li>
                    <li><img src="images/profile-study.png"> Went to DPS Delhi</li>
                    <li><img src="images/profile-home.png"> Lives in Bangalore, India</li>
                    <li><img src="images/profile-location.png"> From Bangalore, India</li>
                </ul>
            </div> -->

            <!-- <div class="profile-intro">
                <div class="title-box">
                    <h3>Photos</h3>
                    <a href="">All Photos</a>
                </div>
                
                <div class="photo-box">
                    <div><img src="images/photo1.png"></div>
                    <div><img src="images/photo2.png"></div>
                    <div><img src="images/photo3.png"></div>
                    <div><img src="images/photo4.png"></div>
                    <div><img src="images/photo5.png"></div>
                    <div><img src="images/photo6.png"></div>
                </div>
            </div> -->

            <div class="profile-intro">
                <div class="title-box">
                    <h3>Friends</h3>
                    <a href="">All Friends</a>
                </div>
                <p><?php echo $count ?></p>
                <div class="friends-box">
                    <?php 
                        if ($rows) {
                            // Loop through each friend and display the data
                            foreach ($rows as $row) {
                                $deleteid[] = $row['id'];
                                
                              //echo $row['id'] . '<br>';
                              $friendName = $row['name'];
                              $friendSurname = $row['surname'];
                              
                          
                              // Display the friend's name and surname as desired
                              $list = $list . "<br>" . $friendName;
                              $list = str_replace($_SESSION['user']['name'], '', $list);
                              if($friendName != $_SESSION['user']['name']){

                              
                              ?>
                              
                                <div><?php echo $friendName ?></div>
                                  <!-- <button type="submit" name="delete">Delete</button> -->
                                  <a href="profile.php?id=<?= $row["id"] ?>" ><i class="material-icons">delete</i></a>
                                  <br>
                              <?php
                              
                              }
                              $count = $count + 1;
                              
                            }
                            // echo $deleteid[7];
                          }
                          $count = $count / 2;
                          
                    ?>
                    <!-- <div><?php echo $list ?></div> -->
                </div>
            </div>

            



        </div>



        <!-- <div class="post-col">
            <div class="write-post-container">
                <div class="user-profile">
                    <img src="images/profile-pic.png">
                    <div>
                        <p>John Nicholson</p>
                        <small>Public <i class="fas fa-caret-down"></i></small>
                    </div>
                </div>
    
                <div class="post-input-container">
                    <textarea rows="3" placeholder="What's on your mind, Jack?"></textarea>
                    <div class="add-post-links">
                        <a href="#"><img src="images/live-video.png"> Live Video</a>
                        <a href="#"><img src="images/photo.png"> Photo/Video</a>
                        <a href="#"><img src="images/feeling.png"> Feeling/Activity</a>
                    </div>
                </div>
            </div>
            <div class="post-container">
                <div class="post-row">
                    <div class="user-profile">
                        <img src="images/profile-pic.png">
                        <div>
                            <p>John Nicholson</p>
                            <span>June 24 2021, 13:40 pm</span>
                        </div>
                    </div>
                    <a href="#"><i class="fas fa-ellipsis-v"></i></a>
                </div>
                <p class="post-text">Subscribe <span>@Easy Tutorials</span> YouTube channel to watch more videos on website developement and UI designs. <a href="">#EasyTutorials</a> <a href="">#YouTubeChannel</a></p>
                <img src="images/feed-image-1.png" class="post-img">
                <div class="post-row">
                    <div class="activity-icons">
                        <div><img src="images/like-blue.png"> 120</div>
                        <div><img src="images/comments.png"> 45</div>
                        <div><img src="images/share.png"> 20</div>
                    </div>
                    <div class="post-profile-icon">
                        <img src="images/profile-pic.png"> <i class="fas fa-caret-down"></i>
                    </div>
                </div>
    
            </div>
    
            <div class="post-container">
                <div class="post-row">
                    <div class="user-profile">
                        <img src="images/profile-pic.png">
                        <div>
                            <p>John Nicholson</p>
                            <span>June 24 2021, 13:40 pm</span>
                        </div>
                    </div>
                    <a href="#"><i class="fas fa-ellipsis-v"></i></a>
                </div>
                <p class="post-text">Like and share this video with friends, tag <span>@Easy Tutorials</span> facebook page on your post. Ask you doubts in the comments <a href="">#EasyTutorials</a> <a href="">#Subscribe</a></p>
                <img src="images/feed-image-2.png" class="post-img">
                <div class="post-row">
                    <div class="activity-icons">
                        <div><img src="images/like.png"> 120</div>
                        <div><img src="images/comments.png"> 45</div>
                        <div><img src="images/share.png"> 20</div>
                    </div>
                    <div class="post-profile-icon">
                        <img src="images/profile-pic.png"> <i class="fas fa-caret-down"></i>
                    </div>
                </div>
    
            </div>
    
            <div class="post-container">
                <div class="post-row">
                    <div class="user-profile">
                        <img src="images/profile-pic.png">
                        <div>
                            <p>John Nicholson</p>
                            <span>June 24 2021, 13:40 pm</span>
                        </div>
                    </div>
                    <a href="#"><i class="fas fa-ellipsis-v"></i></a>
                </div>
                <p class="post-text">Like and share this video with friends, tag <span>@Easy Tutorials</span> facebook page on your post. Ask you doubts in the comments <a href="">#EasyTutorials</a> <a href="">#Subscribe</a></p>
                <img src="images/feed-image-3.png" class="post-img">
                <div class="post-row">
                    <div class="activity-icons">
                        <div><img src="images/like.png"> 120</div>
                        <div><img src="images/comments.png"> 45</div>
                        <div><img src="images/share.png"> 20</div>
                    </div>
                    <div class="post-profile-icon">
                        <img src="images/profile-pic.png"> <i class="fas fa-caret-down"></i>
                    </div>
                </div>
    
            </div>
    
            <div class="post-container">
                <div class="post-row">
                    <div class="user-profile">
                        <img src="images/profile-pic.png">
                        <div>
                            <p>John Nicholson</p>
                            <span>June 24 2021, 13:40 pm</span>
                        </div>
                    </div>
                    <a href="#"><i class="fas fa-ellipsis-v"></i></a>
                </div>
                <p class="post-text">Like and share this video with friends, tag <span>@Easy Tutorials</span> facebook page on your post. Ask you doubts in the comments <a href="">#EasyTutorials</a> <a href="">#Subscribe</a></p>
                <img src="images/feed-image-4.png" class="post-img">
                <div class="post-row">
                    <div class="activity-icons">
                        <div><img src="images/like.png"> 120</div>
                        <div><img src="images/comments.png"> 45</div>
                        <div><img src="images/share.png"> 20</div>
                    </div>
                    <div class="post-profile-icon">
                        <img src="images/profile-pic.png"> <i class="fas fa-caret-down"></i>
                    </div>
                </div>
    
            </div>
    
            <div class="post-container">
                <div class="post-row">
                    <div class="user-profile">
                        <img src="images/profile-pic.png">
                        <div>
                            <p>John Nicholson</p>
                            <span>June 24 2021, 13:40 pm</span>
                        </div>
                    </div>
                    <a href="#"><i class="fas fa-ellipsis-v"></i></a>
                </div>
                <p class="post-text">Like and share this video with friends, tag <span>@Easy Tutorials</span> facebook page on your post. Ask you doubts in the comments <a href="">#EasyTutorials</a> <a href="">#Subscribe</a></p>
                <img src="images/feed-image-5.png" class="post-img">
                <div class="post-row">
                    <div class="activity-icons">
                        <div><img src="images/like.png"> 120</div>
                        <div><img src="images/comments.png"> 45</div>
                        <div><img src="images/share.png"> 20</div>
                    </div>
                    <div class="post-profile-icon">
                        <img src="images/profile-pic.png"> <i class="fas fa-caret-down"></i>
                    </div>
                </div>
    
            </div>
        </div> -->
    </div>



</div>






    <div class="footer">
        <p>Copyright 2021 - Easy Tutorials YouTube Channel</p>
    </div>

    <script src="script.js"></script>
</body>
</html>