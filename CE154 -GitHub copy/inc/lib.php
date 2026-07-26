<!--registration number 2506507-->
<?php

// CHANGE THESE TO MATCH YOUR SETUP!
$db_host = "localhost"; // Keep this the same
$db_user = // redacted due to privacy//
$db_pass = // redacted due to privacy//
$db_name = "ce154_" . $db_user; // This is the database name, created by appending "ce154_" to your username

// Function to connect to the database
function connect(){
	
	// Set the globals so we can access variables outside of the function
    global $db_host, $db_user, $db_pass, $db_name, $conn;
	
	// Create the database connection using MySQLi Procedural
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

	// Print out a message to say what happened
    if  (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    } 

    return $conn;
}


?>
