<!--registration number 2506507-->
<!DOCTYPE html>
<html lang="en">
<body>

<?php
$page_name = "login";

// Include the library file that contains the database connection and custom functions
include('inc/lib.php');

// Add the HTML header 
include "inc/header.php"; 

// Connect to the database
connect();



// Start the user session
session_start();

// Safely read submitted form data and session values 
$userkey = $_SESSION['user_id'] ?? "";
$action = $_REQUEST['action'] ?? "";
$username_reg_post = $_POST['username_reg'] ?? "";
$password_reg_post = $_POST['password_reg'] ?? "";
$username_post = $_POST['username'] ?? "";
$password_post = $_POST['password'] ?? "";

// If we're logging out then clear the session the cookie
if( $action == "logout" ){
    session_destroy(); // Get rid of the session
	header("Location: login.php"); // Redirect to the index page
	exit; // Stop doing anything else on this page
}

if ( $userkey == "" ) { // The user hasn't got a session running so they are not logged in 

	if ($username_reg_post != "" && $password_reg_post != "") { // User is trying to register

		// Set the variables and keep it safe from sql injection
		$username_reg = mysqli_real_escape_string($conn, $_POST['username_reg']);
		$password_reg = md5($_POST['password_reg']); // Encrypt the password to MD5

		//check to see if the username does not already exist
		$sql_check = "SELECT id FROM users WHERE username = '$username_reg'";
		$result_check = mysqli_query($conn, $sql_check);

	if (mysqli_num_rows($result_check) > 0) {

    	echo '<div class="login-message">Username already exists. Please choose another.</div>';
	}else{

	

		
		// Insert the user into the table
		$sql = "INSERT INTO users (username, password) 
					VALUES ('$username_reg', '$password_reg')";

		// Run the query
		mysqli_query($conn, $sql);
		
		// Get the id of the row we just inserted (this is the new user_id
		$user_id_new = mysqli_insert_id($conn);

		// Tell the user what happened
		if ( $user_id_new != "" ) {
		  echo '<div class="login-message">New user created successfully!</div>';
		} else {
		  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
		}
		
		// Set the session variables
		$_SESSION['username'] = $username_reg;
		$_SESSION['user_id'] = $user_id_new;	

		// Set the $userkey so we are now logged in
		$userkey = $user_id_new;

	}
	} elseif ($username_post != "" && $password_post != "") { // User is trying to login
	
		// Set the variables and keep it safe from sql injection
		$username = mysqli_real_escape_string($conn, $username_post);
        $password = $password_post;

		// Retreive any user with the same username
		$sql = "SELECT id, password FROM users WHERE username = '$username'";
		$result = mysqli_query($conn, $sql);
		
		// Loop through the rows
		while($row = mysqli_fetch_assoc($result)) {
			
			// Account exists, now we verify the password.
			if ( $row['password'] == md5($password) ) {
				
				// Verification success! Create the user session variables
				$_SESSION['username'] = $username;
				$_SESSION['user_id'] = $row['id'];
				
				// Tell the user
				echo '<div class="login-message">Welcome back ' . $_SESSION['username'] . '</div>';
				
				// Stop the loop because we found a user
				break;
				
			} 
		}
		if (!isset($_SESSION['user_id'])) {
   		 echo '<div class="login-message">Invalid username or password.</div>';
		}
		
		// Set the $userkey to the page knows we're logged in 
		$userkey = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "";
		
	} 
}




if ( $userkey == "" ) { // We are not logged in so show the login form

	?>
	<div class="login-container">
        <form action="#" method="post">
            <b>REGISTER</b><br>
            <label for="username_reg">Username:</label><br>
            <input type="text" id="username_reg" name="username_reg" value=""><br>
            <label for="password_reg">Password:</label><br>
            <input type="password" id="password_reg" name="password_reg" value=""><br>
            <br/><br/>
            <b>LOGIN</b><br>
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" value=""><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" value=""><br>
            <br/><br/>
            <input type="submit" value="Submit">
        </form>
    </div>

	<?php
} else { // We are logged in so show the rest of the page
	
	echo '<div class="login-message">Congratulations! You are logged in.<br><br><a href="login.php?action=logout">Logout</a></div>';
    
}
include('inc/footer.php')
?>
</body>