<!--registration number 2506507-->
<?php
//  I Set the page name so the header can highlight the current navigation link
$page_name = "Shop";

include('inc/header.php');
//connect to the database through the lib php in inc file
include('inc/lib.php');
connect();
// Get all products from the database so they can be displayed on the shop page
$sql = "SELECT * FROM Bansky_store";
$result = mysqli_query($conn, $sql);
?>
  <div class="page-title">
    <h1>Banksy Merch Store</h1>
    <p>New drops, best sellers, and limited-style pieces—find your next Banksy-inspired favourite today.</p>
  </div>

  <div class="products-grid">
    <!-- Loop through each product row and output one product card per item -->
      <?php while ($product = mysqli_fetch_assoc($result)) { ?>
          <div class="product">
            <!-- Pass the product ID in the URL so the correct product page can be loaded -->
              <a href="merchandise.php?ID=<?php echo $product['ID']; ?>">
                  <img src="<?php echo $product['url']; ?>" alt="<?php echo $product['Name']; ?>">
                  <h2><?php echo $product['Name']; ?></h2>
                  <p class="price">£<?php echo $product['price']; ?></p>
              </a>
          </div>
      <?php } ?>
  </div>

<?php
include('inc/footer.php');
?>