<!--registration number 2506507-->
<?php
//  I Set the page name so the header can highlight the current navigation link
$page_name = "Basket";
// Include the library file so database functions can be used, and connect to said database
// Start the session so login and basket data can be stored and accessed
session_start();
include('inc/lib.php');
connect();

include('inc/header.php');

// Remove item from basket
// If the remove button was clicked, delete that product from the basket session
if (isset($_POST['remove_item'])) {
    $remove_id = (int) $_POST['remove_id'];
   

    if (isset($_SESSION['basket'][$remove_id])) {
        unset($_SESSION['basket'][$remove_id]);
    }
}
if (isset($_POST['remove_item'])) {
    $remove_id = (int) $_POST['remove_id'];

    if (isset($_SESSION['basket'][$remove_id])) {
        unset($_SESSION['basket'][$remove_id]);
    }
}

$item_count = 0;
$total_price = 0;
?>

<div class="basket-content">
    <h1 class="basket-title">Basket</h1>

  <?php
    if (isset($_SESSION['basket']) && !empty($_SESSION['basket'])) {
      // Count the total number of items currently stored in the basket
        foreach ($_SESSION['basket'] as $qty) {
            $item_count += $qty;
        }
    }
    ?>

    <p class="item-number">
        You have <?php echo $item_count; ?> item<?php if ($item_count != 1) echo "s"; ?> in your basket
    </p>

    <div class="layout">

        <div class="basket-items">
            <?php
              
            // Check whether the basket is empty before trying to display any items
            if (!isset($_SESSION['basket']) || empty($_SESSION['basket'])) {
                echo "<p>Your basket is empty.</p>";
            } else {

                foreach ($_SESSION['basket'] as $product_id => $qty) {

                    $product_id = (int) $product_id;
                    $sql = "SELECT ID, Name, price, url FROM Bansky_store WHERE ID = $product_id";
                    $result = mysqli_query($conn, $sql);
                    $product = mysqli_fetch_assoc($result);

                    if ($product) {
                         
                        // Check whether the basket is empty before trying to display any items
                        $item_total = $product['price'] * $qty;
                        // Add the item total to the overall basket total
                        $total_price += $item_total;
            ?>
                        <div>
                            <img src="<?php echo $product['url']; ?>" alt="<?php echo $product['Name']; ?>">
                            <div class="item-info">
                                <h2><?php echo $product['Name']; ?></h2>
                                <p>Qty:<?php echo $qty; ?></p>

                                <form method="post">
                                    <input type="hidden" name="remove_id" value="<?php echo $product['ID']; ?>">
                                    <button type="submit" name="remove_item">Remove item</button>
                                </form>
                            </div>

                            <div class="item-price">
                                <p class="price">£<?php echo number_format($product['price'], 2); ?></p>
                                <p>Item total : £<?php echo number_format($item_total, 2); ?></p>
                            </div>
                        </div>
            <?php
                    }
                }
            }
            ?>
        </div>

        <div class="basket-summary">
            <h2>Order Summary</h2>

            <div class="summary-row">
                <p>Total price:</p>
                <p>£<?php echo number_format($total_price, 2); ?></p>
            </div>

            <a class="checkout">Checkout</a>
            <a class="continue" href="shop.php">Continue shopping</a>
        </div>

    </div>
</div>

<?php
include('inc/footer.php');
?>