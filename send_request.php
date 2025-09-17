<?php
// Assuming you have established a PDO connection ($db) as shown in your previous code snippet
session_start();
require_once "userdb.php" ;

// Assuming you have established a PDO connection ($db) as shown in your previous code snippet

// Prepare the query to select all rows from the friend_requests table
$query = "SELECT * FROM friend_requests";
$stmt = $db->prepare($query);

// Execute the query
$stmt->execute();

// Fetch all rows as an associative array
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if any rows were returned
if ($rows) {
  // Loop through each row and display the data
  foreach ($rows as $row) {
    
    $senderId = $row['sender_id'];
    $receiverId = $row['receiver_id'];
    $status = $row['status'];
    

    // Display the data as desired
    
    echo "Sender ID: $senderId<br>";
    echo "Receiver ID: $receiverId<br>";
    echo "Status: $status<br>";
    
    echo "<br>";
  }
} else {
  echo "No friend requests found.";
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Retrieve the user ID of the recipient from the form submission
  $recipientUserId = $_POST['recipientUserId'];
  echo $recipientUserId;
  

  // Assuming you have the sender's ID stored in the session or obtained it from the logged-in user's data
  $senderId = $_SESSION['user']['id'];

  // Perform the necessary logic to send the friend request
  // For example, you can insert a new row into the friend_requests table

  // Prepare the query to insert the friend request into the friend_requests table
  $query = "INSERT INTO friend_requests (sender_id, receiver_id, status) VALUES (?, ?,'pending')";
  $stmt = $db->prepare($query);

  // Bind the parameters and execute the query
  $stmt->execute([$senderId, $recipientUserId]);

  // Redirect the user to a different page or display a success message
  echo "Friend request sent successfully!";
  exit;


}
?>