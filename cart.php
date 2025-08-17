<?php
session_start();

$prices = [
    "Lemongrass and Oil - ৳500" => 500,
    "Wet & Wild Matte Lipstick - ৳450" => 450,
    "Coconut Oil - ৳400" => 400,
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$cart = &$_SESSION['cart'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $product => $qty) {
            $qty = (int)$qty;
            if ($qty > 0) {
                $cart[$product] = $qty;
            } else {
                unset($cart[$product]);
            }
        }
    }
    if (isset($_POST['remove_product'])) {
        $productToRemove = $_POST['remove_product'];
        unset($cart[$productToRemove]);
    }
    if (isset($_POST['clear_cart'])) {
        $cart = [];
    }
    if (isset($_POST['order'])) {
        $totalAmount = 0;
        foreach ($cart as $product => $qty) {
            if (isset($prices[$product])) {
                $totalAmount += $prices[$product] * $qty;
            }
        }
        $_SESSION['cart_total'] = $totalAmount;
        header("Location: delivery_location.php");
        exit;
    }
    header("Location: cart.php");
    exit;
}

function cartTotal($cart, $prices) {
    $total = 0;
    foreach ($cart as $product => $qty) {
        if (isset($prices[$product])) {
            $total += $prices[$product] * $qty;
        }
    }
    return $total;
}

$totalAmount = cartTotal($cart, $prices);
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8" />
<title>আপনার কার্ট | Ki Lagbe</title>
<style>
body { font-family: Arial, sans-serif; background: #f8f9fa; padding: 20px; color: #333; }
h1 { text-align: center; color: #6f42c1; margin-bottom: 30px; }
table { border-collapse: collapse; width: 80%; margin: auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
th, td { border: 1px solid #ddd; padding: 15px; text-align: center; font-size: 16px; }
th { background-color: #6f42c1; color: white; font-weight: 600; }
.qty-control { display: flex; justify-content: center; align-items: center; gap: 8px; }
.qty-control button { background-color: #e6e0f7; color: black; border: none; padding: 5px 12px; font-size: 20px; border-radius: 5px; cursor: pointer; user-select: none; transition: background-color 0.3s ease; }
.qty-control button:hover { background-color: #d1c4f0; }
.qty-number { min-width: 40px; font-weight: bold; font-size: 16px; user-select: none; border: 1px solid #ccc; border-radius: 4px; padding: 4px 8px; text-align: center; }
.total-row td { font-weight: bold; font-size: 18px; background: #f0f0f0; }
.total-row td#cartTotal { text-align: left; }
.action-buttons {
  width: 80%;
  margin: 30px auto 0;
  display: flex;
  justify-content: space-between;
  gap: 10px;
}
.action-buttons button {
  padding: 12px;
  font-size: 18px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-weight: bold;
  flex: 1;
}
.clear-btn {
  background-color: #dc3545;
  color: white;
}
.clear-btn:hover {
  background-color: #c82333;
}
.order-btn {
  background-color: #28a745;
  color: white;
}
.order-btn:hover {
  background-color: #218838;
}
.empty-message {
  text-align: center;
  font-size: 18px;
  margin-top: 50px;
}
.empty-message a {
  color: green;
  text-decoration: none;
  font-weight: bold;
}
.empty-message a:hover {
  text-decoration: underline;
}
.remove-btn {
  background-color: #dc3545;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: bold;
  font-size: 14px;
  transition: background-color 0.3s ease;
}
.remove-btn:hover {
  background-color: #b02a37;
}
.home-button {
  width: 80%;
  margin: 20px auto 0;
  display: flex;
}

.home-button a {
  flex: 1;
  text-align: center;
  display: block;
  background-color:rgb(61, 132, 247);
  color: white;
  padding: 14px 20px;
  border-radius: 8px;
  text-decoration: none;
  font-size: 16px;
  font-weight: bold;
  transition: background-color 0.3s ease;
}
.home-button a:hover {
  background-color:rgb(39, 109, 240);
}
</style>
</head>
<body>

<h1>আপনার কার্ট</h1>

<?php if (empty($cart)): ?>
  <p class="empty-message">
    কার্টে কোনো পণ্য নেই।<br>
    <a href="index.php">কেনাকাটা করতে এখানে ক্লিক করুন...</a>
  </p>
<?php else: ?>

<form method="post" id="cartForm" action="cart.php">
  <table>
    <tr>
      <th>পণ্য</th>
      <th>পরিমাণ</th>
      <th>একক দাম (৳)</th>
      <th>মোট (৳)</th>
      <th>মুছুন</th>
    </tr>
    <?php foreach ($cart as $product => $qty):
        $price = $prices[$product] ?? 0;
    ?>
    <tr data-product="<?= htmlspecialchars($product) ?>">
      <td><?= htmlspecialchars($product) ?></td>
      <td>
        <div class="qty-control">
          <button type="button" class="decrease">−</button>
          <input type="number" name="quantities[<?= htmlspecialchars($product) ?>]" value="<?= $qty ?>" min="1" class="qty-number" />
          <button type="button" class="increase">+</button>
        </div>
      </td>
      <td class="unit-price" data-price="<?= $price ?>"><?= number_format($price, 2) ?> &times; <span class="qty-display"><?= $qty ?></span></td>
      <td class="total"><?= number_format($price * $qty, 2) ?></td>
      <td>
        <button type="submit" name="remove_product" value="<?= htmlspecialchars($product) ?>" class="remove-btn">Remove</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <tr class="total-row">
      <td colspan="3" style="text-align:right;">মোট</td>
      <td id="cartTotal">৳ <?= number_format($totalAmount, 2) ?></td>
      <td></td>
    </tr>
  </table>

  <div class="action-buttons">
    <button type="submit" name="clear_cart" value="1" class="clear-btn" formnovalidate onclick="return confirm('কার্ট খালি করতে চান?');">✖ কার্ট খালি করুন</button>
    <button type="submit" name="order" value="1" class="order-btn">✔ অর্ডার নিশ্চিত করুন</button>
  </div>
</form>

<div class="home-button">
  <a href="index.php">আরো পণ্য যুক্ত করুন</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const cartForm = document.getElementById('cartForm');

  function updateTotals() {
    let totalSum = 0;
    cartForm.querySelectorAll('tr[data-product]').forEach(row => {
      const price = parseFloat(row.querySelector('.unit-price').dataset.price);
      const qtyInput = row.querySelector('.qty-number');
      const qtyDisplay = row.querySelector('.qty-display');
      let qty = parseInt(qtyInput.value) || 1;
      if (qty < 1) qty = 1;
      qtyInput.value = qty;
      qtyDisplay.textContent = qty;
      const totalCell = row.querySelector('.total');
      const total = price * qty;
      totalCell.textContent = total.toFixed(2);
      totalSum += total;
    });
    document.getElementById('cartTotal').textContent = '৳ ' + totalSum.toFixed(2);
  }

  cartForm.querySelectorAll('.increase').forEach(button => {
    button.addEventListener('click', () => {
      const row = button.closest('tr');
      const qtyInput = row.querySelector('.qty-number');
      qtyInput.value = parseInt(qtyInput.value) + 1;
      updateTotals();
    });
  });

  cartForm.querySelectorAll('.decrease').forEach(button => {
    button.addEventListener('click', () => {
      const row = button.closest('tr');
      const qtyInput = row.querySelector('.qty-number');
      if (parseInt(qtyInput.value) > 1) {
        qtyInput.value = parseInt(qtyInput.value) - 1;
        updateTotals();
      }
    });
  });

  cartForm.querySelectorAll('.qty-number').forEach(input => {
    input.addEventListener('input', () => {
      if (input.value === '' || isNaN(input.value) || parseInt(input.value) < 1) {
        input.value = 1;
      }
      updateTotals();
    });
  });

  updateTotals();
});
</script>

<?php endif; ?>

</body>
</html>
