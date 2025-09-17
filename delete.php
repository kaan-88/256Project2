<?php
   require "userdb.php" ;
   $id = $_GET["id"] ;

   $query = "UPDATE friend_requests SET status = 'pending' WHERE sender_id = ? or receiver_id = ?";
    $stmt = $db->prepare($query);
          
            // Bind the parameter and execute the query
    $stmt->execute([$id,$id]);
        header("Location: profile.php") ;

//    $stmt = $db->prepare("delete from csrf_forum where id = ?") ;
//    $stmt->execute([$id]) ;
//    header("Location: main.php") ;