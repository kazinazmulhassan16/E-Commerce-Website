<?php
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_POST['add'])) {
    $product = $_POST['product'];
    $_SESSION['cart'][$product] = ($_SESSION['cart'][$product] ?? 0) + 1;
    header("Location: index.php");
    exit;
}

if (isset($_POST['remove'])) {
    $product = $_POST['product'];
    unset($_SESSION['cart'][$product]);
    header("Location: index.php");
    exit;
}

if (isset($_POST['buy_product'])) {
    $product = $_POST['buy_product'];
    $_SESSION['cart'][$product] = ($_SESSION['cart'][$product] ?? 0) + 1;
    header("Location: cart.php");
    exit;
}

function inCart($product) {
    return isset($_SESSION['cart'][$product]);
}

function getCartQuantity() {
    return array_sum($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ki Lagbe - Home</title>
  <style>
    body { margin: 0; padding: 0; font-family: sans-serif; background: #f8f9fa; }
    header {
      background: #6f42c1; color: white; padding: 10px 20px;
      display: flex; justify-content: space-between; align-items: center;
      position: fixed; top: 0; width: 100%; z-index: 1000;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    header h1 { margin: 0; font-size: 32px; flex-shrink: 0; }
    .cart-container {
      display: flex; align-items: center; font-weight: bold; font-size: 16px;
      cursor: pointer; background: #5a35a1; padding: 6px 16px;
      border-radius: 5px; color: white; user-select: none; transition: background 0.3s;
      text-decoration: none; margin-right: 50px;
    }
    .cart-container:hover { background: #482e86; }
    .cart-count {
      background: #ffd500; color: black; font-weight: bold;
      width: 22px; height: 22px; display: flex; justify-content: center; align-items: center;
      margin-left: 8px; font-size: 14px; user-select: none; border-radius: 50%;
    }
    .search-bar { margin-top: 70px; text-align: center; }
    .search-bar input {
      width: 300px; padding: 10px; font-size: 16px;
      border-radius: 6px; border: 1px solid #ccc;
    }
    .container {
      display: flex; flex-wrap: wrap; justify-content: center;
      padding: 20px; gap: 20px;
    }
    .product {
      background: white; border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.05);
      padding: 20px; width: 250px;
      display: flex; flex-direction: column; align-items: center;
    }
    .product h2 {
      margin-bottom: 15px; font-size: 18px; text-align: center;
    }
    .buttons {
      display: flex;
      gap: 10px;
      width: 100%;
      justify-content: center;
      margin-top: 10px;
    }
    .buttons form {
      flex: 1;
    }
    button {
      border: none; padding: 10px; font-weight: bold;
      border-radius: 5px; cursor: pointer; width: 100%;
      font-size: 16px;
      transition: background 0.3s ease;
    }
    .add {
      background: #28a745; color: white;
    }
    .add:hover {
      background: #218838;
    }
    .buy {
      background: #007bff; color: white;
    }
    .buy:hover {
      background: #0056b3;
    }
    .added-text {
      margin-top: 10px; font-size: 14px; color: black;
      font-weight: bold; user-select: none; text-align: center;
      background: #e0e0e0; padding: 5px; border-radius: 4px;
      flex: 1;
      display: flex; align-items: center; justify-content: center;
    }
    .remove-button {
      margin-top: 10px;
      background: #dc3545;
      color: white;
      border: none;
      padding: 6px 10px;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
      font-size: 14px;
      flex: 0 0 auto;
    }
    .remove-button:hover {
      background: #b02a37;
    }
    footer {
      text-align: center;
      background: #eee;
      padding: 20px;
      font-size: 15px;
      line-height: 1.6;
    }
    footer strong {
      color: #000;
    }
  </style>
</head>
<body>
<header>
  <h1>Ki Lagbe?</h1>
  <a href="cart.php" class="cart-container" id="cartLink">
    🛒 Cart
    <div id="cartCount" class="cart-count"><?= getCartQuantity() ?></div>
  </a>
</header>

<div class="search-bar">
  <input type="text" id="searchInput" placeholder="Search products...">
</div>

<div class="container" id="productContainer">
<?php
$products = [
  [
    "name" => "Lemongrass and Oil",
    "price" => 500,
    "image" => "images/lemongrassOil.jpg"
  ],
  [
    "name" => "Wet & Wild Matte Lipstick",
    "price" => 450,
    "image" => "images/wwLipstick.jpg"
  ],
  [
    "name" => "Coconut Oil",
    "price" => 400,
    "image" => "images/lemongrassOil.jpg"
  ],
];

foreach ($products as $product):
  $fullName = $product['name'] . " - ৳" . $product['price'];
  $in_cart = inCart($fullName);
?>
  <div class="product">
    <a href="product.php?product=<?= urlencode($fullName) ?>" style="width: 100%; display: block; margin-bottom: 10px; cursor: pointer;">
      <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%; height:150px; object-fit: contain; border-radius: 8px;">
    </a>
    <h2><?= htmlspecialchars($fullName) ?></h2>
    <div class="buttons">
      <?php if (!$in_cart): ?>
        <form method="post" action="index.php" style="flex:1;">
          <input type="hidden" name="product" value="<?= htmlspecialchars($fullName) ?>">
          <button type="submit" name="add" class="add">Add to Cart</button>
        </form>
        <form method="post" action="index.php" style="flex:1;">
          <input type="hidden" name="buy_product" value="<?= htmlspecialchars($fullName) ?>">
          <button type="submit" class="buy">Buy Now</button>
        </form>
      <?php else: ?>
        <form method="post" action="index.php" style="flex:0 0 auto;">
          <input type="hidden" name="product" value="<?= htmlspecialchars($fullName) ?>">
          <button type="submit" name="remove" class="remove-button">✖ Remove</button>
        </form>
        <div class="added-text">✔ Added to Cart</div>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
</div>

<footer>
  &copy; 2025 Ki Lagbe. All rights reserved.<br>
  <strong>যোগাযোগ:</strong> 📞 01831724260<br>
  <strong>পেমেন্ট:</strong> আমরা <strong>bKash</strong> এবং <strong>Nagad</strong> এ পেমেন্ট গ্রহণ করি।
</footer>

<script>
  const searchInput = document.getElementById('searchInput');
  const products = document.querySelectorAll('.product');

  searchInput.addEventListener('input', () => {
    const query = searchInput.value.toLowerCase();

    products.forEach(product => {
      const name = product.querySelector('h2').textContent.toLowerCase();
      if (name.includes(query)) {
        product.style.display = 'flex';
      } else {
        product.style.display = 'none';
      }
    });
  });
</script>
</body>
</html>
