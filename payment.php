<?php
session_start();

// delivery_location থেকে আসা ডেটা সেশন এ রাখি
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['division'] = $_POST['division'] ?? '';
    $_SESSION['district'] = $_POST['district'] ?? '';
    $_SESSION['thana'] = $_POST['thana'] ?? '';
    $_SESSION['address'] = $_POST['address'] ?? '';
}

// প্রোডাক্টের দাম
$prices = [
    "Lemongrass and Oil - ৳500" => 500,
    "Wet & Wild Matte Lipstick - ৳450" => 450,
    "Coconut Oil - ৳400" => 400,
];

function cartTotal($cart, $prices) {
    $total = 0;
    foreach ($cart as $product => $qty) {
        if (isset($prices[$product])) {
            $total += $prices[$product] * $qty;
        }
    }
    return $total;
}

$cart = $_SESSION['cart'] ?? [];
$subTotal = cartTotal($cart, $prices);
$deliveryCharge = 130;
$grandTotal = $subTotal + $deliveryCharge;
$paymentNumber = "সেন্ড মানি করুন : 01831724260";
?>

<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8" />
  <title>পেমেন্ট করুন | Ki Lagbe</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    * { box-sizing: border-box; }
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, sans-serif;
      margin: 0;
      padding: 0 10px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      color: #2c3e50;
    }
    .container {
      background: #fff;
      margin: 30px 0;
      padding: 20px 22px;
      border-radius: 10px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      max-width: 480px;
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }
    h1 {
      text-align: center;
      font-size: 26px;
      font-weight: 800;
      margin-bottom: 10px;
    }
    .info-box {
      background:rgb(249, 249, 249);
      border: 1.5px dotted rgb(76, 77, 79);
      color:rgb(133, 133, 133);
      padding: 8px 12px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 500;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .total-amount {
      background: #d4edda;
      border: 1.5px solid #27ae60;
      color: #27ae60;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 20px;
      font-weight: 700;
      display: flex;
      justify-content: space-between;
      align-items: center;
      min-height: 42px;
    }
    .payment-number {
      background: #e0e7ff;
      border: 1.5px solid #4f46e5;
      color: #3730a3;
      padding: 6px 10px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      display: flex;
      justify-content: space-between;
      align-items: center;
      min-height: 34px;
    }
    .copy-btn {
      background-color: #4f46e5;
      color: white;
      border: none;
      padding: 5px 8px;
      border-radius: 5px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      min-width: 55px;
      transition: all 0.3s ease;
    }
    .copy-btn.copied {
      background-color: #10b981 !important;
      color: #fff !important;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    label {
      font-weight: 600;
      font-size: 15px;
      margin-bottom: 3px;
    }
    input[type="text"] {
      padding: 9px 11px;
      font-size: 15px;
      border: 1.5px solid #ccc;
      border-radius: 6px;
      width: 100%;
    }
    input[type="text"]:focus {
      border-color: #6f42c1;
      outline: none;
    }
    .payment-methods {
      display: flex;
      gap: 15px;
      align-items: center;
    }
    .payment-methods label {
      font-size: 15px;
      font-weight: 600;
    }
    input[type="radio"] {
      margin-right: 6px;
    }
    button[type="submit"] {
      background-color: #2980b9;
      border: none;
      padding: 12px 0;
      border-radius: 8px;
      font-size: 16px;
      color: #fff;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 8px;
    }
    button[type="submit"]:hover {
      background-color: #1c5980;
    }
  </style>

  <script>
    function copyPaymentNumber() {
      const copyBtn = document.getElementById('copy-btn');
      const numberText = document.getElementById('payment-number-text').textContent;

      const tempInput = document.createElement('input');
      tempInput.style.position = 'absolute';
      tempInput.style.left = '-9999px';
      tempInput.value = numberText;
      document.body.appendChild(tempInput);
      tempInput.select();
      document.execCommand('copy');
      document.body.removeChild(tempInput);

      copyBtn.textContent = '✓ কপি হয়েছে';
      copyBtn.classList.add('copied');
      copyBtn.disabled = true;

      setTimeout(() => {
        copyBtn.textContent = 'কপি';
        copyBtn.classList.remove('copied');
        copyBtn.disabled = false;
      }, 2000);
    }
  </script>
</head>
<body>
  <div class="container">
    <h1>পেমেন্ট করুন</h1>

    <div class="info-box">
      <div>প্রোডাক্ট মূল্য: ৳<?php echo number_format($subTotal, 2); ?></div>
      <div>+ ডেলিভারি চার্জ: ৳<?php echo number_format($deliveryCharge, 2); ?></div>
    </div>

    <div class="total-amount">
      <span>মোট পরিমাণ:</span>
      <span>৳<?php echo number_format($grandTotal, 2); ?></span>
    </div>

    <div class="payment-number">
      <span id="payment-number-text"><?php echo $paymentNumber; ?></span>
      <button type="button" class="copy-btn" id="copy-btn" onclick="copyPaymentNumber()">কপি</button>
    </div>

    <form action="submit_payment.php" method="post">
      <label for="customer_name">নাম:</label>
      <input type="text" id="customer_name" name="customer_name" required />

      <label for="customer_mobile">মোবাইল:</label>
      <input type="text" id="customer_mobile" name="customer_mobile" required />

      <label>পেমেন্ট মাধ্যম:</label>
      <div class="payment-methods">
        <label><input type="radio" name="method" value="bKash" required> bKash</label>
        <label><input type="radio" name="method" value="Nagad" required> Nagad</label>
      </div>

      <label for="transaction_id">ট্রানজেকশন আইডি:</label>
      <input type="text" id="transaction_id" name="transaction_id" required />

      <button type="submit">পেমেন্ট সম্পন্ন করেছি ✅</button>
    </form>
  </div>
</body>
</html>
