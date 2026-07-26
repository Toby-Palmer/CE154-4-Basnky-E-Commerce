<!--registration number 2506507-->
<!DOCTYPE html>
  <html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css?v=5">
  <title><?php echo isset($page_name) && $page_name != "" ? $page_name : "Banksy Web"; ?></title>
</head>
  <div class="header">
    <div class="logo">
	<!-- the php checks the current page name and sets the class current which had stlying in css -->
      <a href="index.php" <?php if ($page_name == "Home") echo 'class="current"' ?>>Company Logo</a>
   
    </div>

    <div class="header-right">
      <ul>
        <li><a href="biography.php"<?php if ($page_name == "Biography") echo 'class="current"' ?>>Biography</a></li>
        <li><a href="shop.php" <?php if ($page_name == "Shop") echo 'class="current"' ?>> Shop</a></li>
        <li><a href="login.php"<?php if ($page_name == "login") echo 'class="current"' ?>>Log in</a></li>
        <li><a href="basket.php"<?php if ($page_name == "Basket") echo 'class="current"' ?>>Basket</a></li>
      </ul>
    </div>
  </div>
