<?php
session_start();

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$products = [
  "Lemongrass and Oil - ৳500" => [
    "name" => "Lemongrass and Oil",
    "price" => 500,
    "image" => "images/lemongrassOil.jpg",
    "description" => "Fresh lemongrass oil for skin and hair care."
  ],
  "Wet & Wild Matte Lipstick - ৳450" => [
    "name" => "Wet & Wild Matte Lipstick",
    "price" => 450,
    "image" => "images/wwLipstick.jpg",
    "description" => "Long-lasting matte lipstick in multiple shades."
  ],
  "Coconut Oil - ৳400" => [
  "name" => "Coconut Oil",
    "price" => 400,
    "image" => "images/lemongrassOil.jpg",
    "description" => "Premium quality Coconut Oil."
  ],
];

// GET থেকে product পেয়েছি
$productKey = $_GET['product'] ?? null;

// যদি product পাওয়া না যায় বা প্রোডাক্ট লিস্টে না থাকে, হোমে রিডাইরেক্ট
if (!$productKey || !isset($products[$productKey])) {
    header("Location: index.php");
    exit;
}

$product = $products[$productKey];

// POST হ্যান্ডেলিং - add, buy, remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $_SESSION['cart'][$productKey] = ($_SESSION['cart'][$productKey] ?? 0) + 1;
        header("Location: product.php?product=" . urlencode($productKey));
        exit;
    }
    if (isset($_POST['buy'])) {
        $_SESSION['cart'][$productKey] = ($_SESSION['cart'][$productKey] ?? 0) + 1;
        header("Location: cart.php");
        exit;
    }
    if (isset($_POST['remove'])) {
        unset($_SESSION['cart'][$productKey]);
        header("Location: product.php?product=" . urlencode($productKey));
        exit;
    }
}

function getCartQuantity() {
    return array_sum($_SESSION['cart']);
}

$inCart = isset($_SESSION['cart'][$productKey]);
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= htmlspecialchars($product['name']) ?> | Ki Lagbe</title>
<style>
  body { margin: 0; padding: 0; font-family: sans-serif; background: #f8f9fa; }
  header {
    background: #6f42c1; color: white; padding: 10px 20px;
    display: flex; justify-content: space-between; align-items: center;
    position: fixed; top: 0; width: 100%; z-index: 1000;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  header h1 {
    margin: 0; font-size: 32px; flex-shrink: 0; cursor: pointer;
  }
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

  main {
    margin-top: 80px;
    max-width: 900px;
    background: white;
    margin-left: auto;
    margin-right: auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.05);
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
  }
  img {
    width: 350px;
    height: 350px;
    object-fit: contain;
    border-radius: 10px;
  }
  .details {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: left;
    min-width: 250px;
  }
  h2 {
    font-size: 28px;
    margin-bottom: 10px;
  }
  p.price {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 20px;
  }
  p.description {
    font-size: 18px;
    margin-bottom: 30px;
    color: #555;
  }
  .buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-start;
    margin-bottom: 10px;
  }
  form {
    flex: none;
    width: 150px;
  }
  button {
    border: none; padding: 12px 25px; font-weight: bold;
    border-radius: 5px; cursor: pointer;
    font-size: 18px;
    transition: background 0.3s ease;
    width: 100%;
  }
  button:disabled, button[disabled]{
    background: #ccc !important;
    cursor: default;
    color: #666 !important;
  }
  .add {
    background: #28a745; color: white;
  }
  .add:hover:not(:disabled) {
    background: #218838;
  }
  .buy {
    background: #007bff; color: white;
  }
  .buy:hover {
    background: #0056b3;
  }
  .remove {
    background: #dc3545; color: white;
  }
  .remove:hover {
    background: #b02a37;
  }
  .home-link {
    margin-top: 0;
  }
  .home-link a {
    text-decoration: none;
    color: #6f42c1;
    font-weight: bold;
    font-size: 16px;
    padding-left: 5px;
  }
  .home-container {
    display: flex;
    align-items: center;
    gap: 15px;
  }
  footer {
    text-align: center; background: #eee; padding: 15px; margin-top: 30px;
  }

  /* Responsive for mobile */
  @media (max-width: 700px) {
    main {
      flex-direction: column;
      padding: 15px;
      max-width: 100%;
    }
    img {
      width: 100%;
      height: auto;
      max-height: 400px;
    }
    .buttons {
      flex-direction: column;
      width: 100%;
    }
    form {
      width: 100%;
    }
    .home-container {
      justify-content: flex-start;
      margin-top: 5px;
    }
  }
</style>
</head>
<body>
<header>
  <h1 onclick="window.location.href='index.php'">Ki Lagbe?</h1>
  <a href="cart.php" class="cart-container" id="cartLink">
    🛒 Cart
    <div id="cartCount" class="cart-count"><?= getCartQuantity() ?></div>
  </a>
</header>

<main>
  <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
  <div class="details">
    <h2><?= htmlspecialchars($product['name']) ?></h2>
    <p class="price">৳ <?= number_format($product['price'], 2) ?></p>
    <p class="description"><?= htmlspecialchars($product['description']) ?></p>

    <div class="buttons">
      <form method="post" action="product.php?product=<?= urlencode($productKey) ?>">
        <button type="submit" name="add" class="add" <?= $inCart ? 'disabled' : '' ?>>Add to Cart</button>
      </form>

      <?php if ($inCart): ?>
        <form method="post" action="product.php?product=<?= urlencode($productKey) ?>">
          <button type="submit" name="remove" class="remove">Remove</button>
        </form>
      <?php else: ?>
        <form method="post" action="product.php?product=<?= urlencode($productKey) ?>">
          <button type="submit" name="buy" class="buy">Buy Now</button>
        </form>
      <?php endif; ?>

      <div class="home-container">
        <div class="home-link">
          <a href="index.php">← হোম পেজে ফিরে যান</a>
        </div>
      </div>
    </div>
  </div>
</main>

<footer>
  &copy; 2025 Ki Lagbe. All rights reserved.
</footer>
</body>
</html>
