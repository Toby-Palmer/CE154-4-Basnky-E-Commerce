<!--registration number 2506507-->
<?php
$page_name = "";
include('inc/header.php');
?>
<?php
//connect to the database through the lib php in inc file
include('inc/lib.php');

connect();
// Start the session so login and basket data can be stored and accessed
session_start();

//code below has a safety check incase the result is invalid
//the code sets variables from the results from the query

// Read the selected product ID from the URL

$id = isset($_GET['ID']) ? (int) $_GET['ID'] : 0;

// Select the product from the database that matches the ID in the URL

$sql = "SELECT * FROM 	Bansky_store WHERE ID = $id";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    // Fetch the product row as an associative array
    $product = mysqli_fetch_assoc($result);

    // Store the product values in variables so they can be displayed in the HTML
    $product_name = $product['Name'];
    $price = $product['price'];
    $category = $product['category'];
    $date = $product['published date'];
    $description = $product['description'];
    $image = $product['url'];
} else {
    $product_name = "Product not found";
    $price = "";
    $category = "";
    $date = "";
    $description = "This product could not be found.";
    $image = "";
}

// this makes it so clickng add to basket will add store an item
if (isset($_POST['add_to_basket'])) {

    
    // Get the product ID from the hidden form field
    $product_id = (int)$_POST['product_id'];

    // Create the basket session array if it does not already exist
    if (!isset($_SESSION['basket'])) {
        $_SESSION['basket'] = [];
    }
    // If the product is already in the basket, increase the quantity by 1
    // if not add it to the basket with quantity 1

    if (isset($_SESSION['basket'][$product_id])) {
        $_SESSION['basket'][$product_id]++;
    } else {
        $_SESSION['basket'][$product_id] = 1;
    }

    echo '<div class="login-message">Item added to basket.</div>';
}
?>
<!-- the code below is the same layout as the shop before (except for add to basket)
 where i have set variable for each row in the product database i can simply add the varaible where the information was last time
 this means i dont need 8+ pages for each product now -->

<div class="product-container">
    <div class="product-image">
        <img src="<?php echo $image; ?>" alt="<?php echo $product_name; ?>">
    </div>

    <div class="product-information">
        <h1><?php echo $product_name; ?></h1>
        <p class="price">£<?php echo $price; ?></p>
        <p><?php echo $category; ?>/<?php echo $date; ?></p>
        <p><?php echo $description; ?></p>
        <form method="post">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
            <input type="submit" name="add_to_basket" value="Add to Basket">
        </form>
    </div>
</div>     
<?php
include('inc/footer.php');
?>