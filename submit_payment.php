<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$host = "sql112.infinityfree.com";
$username = "if0_39310729";
$password = "shadhin60";
$database = "if0_39310729_payment_system";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("❌ ডেটাবেস কানেক্ট করতে ব্যর্থ: " . $conn->connect_error);
}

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

$name = trim($_POST['customer_name'] ?? '');
$mobile = trim($_POST['customer_mobile'] ?? '');
$trxid = trim($_POST['transaction_id'] ?? '');
$method = trim($_POST['method'] ?? '');

$division = $_SESSION['division'] ?? '';
$district = $_SESSION['district'] ?? '';
$thana = $_SESSION['thana'] ?? '';
$address = $_SESSION['address'] ?? '';
$cart = $_SESSION['cart'] ?? [];
$total = cartTotal($cart, $prices) + 130;
?>

<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>অর্ডার কনফার্মেশন | Ki Lagbe</title>
  <style>
    body {
      background-color: #f7f9fb;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }
    .confirmation {
      background: white;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
      max-width: 500px;
      width: 100%;
      text-align: center;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    h2 {
      color: #27ae60;
      margin: 0;
      font-size: 20px;
    }
    h3 {
      color: #c0392b;
      margin: 0;
      font-size: 18px;
    }
    .details {
      background: #f1f5f9;
      padding: 15px 20px;
      border-radius: 8px;
      text-align: left;
      display: flex;
      flex-direction: column;
      gap: 10px;
      font-size: 15px;
    }
    .details p {
      margin: 0;
    }
    ul {
      padding-left: 18px;
      margin: 6px 0;
      text-align: left;
    }
    li {
      font-size: 14px;
    }
    .instructions {
      background: #fff8d1;
      padding: 10px;
      border-left: 4px solid #17a2b8;
      border-radius: 6px;
      font-size: 14px;
    }
    a.btn-home {
      padding: 12px;
      background: #2e86de;
      color: white;
      font-weight: bold;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      box-sizing: border-box;
      text-decoration: none;
      display: inline-block;
    }
    a.btn-home:hover {
      background: #1b4f72;
    }
    @media (max-width: 480px) {
      .confirmation {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="confirmation">
    <?php
    if ($name && $mobile && $trxid && $method && $total > 0 && !empty($cart)) {
        $stmt = $conn->prepare("INSERT INTO payments (name, mobile, transaction_id, method, total, division, district, thana, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdssss", $name, $mobile, $trxid, $method, $total, $division, $district, $thana, $address);

        if ($stmt->execute()) {
            $payment_id = $stmt->insert_id;
            $stmt->close();

            $success = true;
            foreach ($cart as $product => $qty) {
                $unit_price = $prices[$product] ?? 0;
                $subtotal = $unit_price * $qty;

                $stmt2 = $conn->prepare("INSERT INTO payment_items (payment_id, customer_name, product_name, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt2) {
                    $stmt2->bind_param("issiii", $payment_id, $name, $product, $qty, $unit_price, $subtotal);
                    if (!$stmt2->execute()) {
                        $success = false;
                        break;
                    }
                    $stmt2->close();
                } else {
                    $success = false;
                    break;
                }
            }

            if ($success) {
                unset($_SESSION['cart'], $_SESSION['division'], $_SESSION['district'], $_SESSION['thana'], $_SESSION['address']);
                ?>
                <h2>✅ আপনার অর্ডারটি সফলভাবে আমাদের ডেটাবেসে যুক্ত হয়েছে।</h2>
                <div class="details">
                  <p><strong>নাম:</strong> <?= htmlspecialchars($name) ?></p>
                  <p><strong>মোবাইল:</strong> <?= htmlspecialchars($mobile) ?></p>
                  <p><strong>পেমেন্ট মাধ্যম:</strong> <?= htmlspecialchars($method) ?></p>
                  <p><strong>Transaction ID:</strong> <?= htmlspecialchars($trxid) ?></p>
                  <p><strong>বিভাগ:</strong> <?= htmlspecialchars($division) ?></p>
                  <p><strong>জেলা:</strong> <?= htmlspecialchars($district) ?></p>
                  <p><strong>থানা:</strong> <?= htmlspecialchars($thana) ?></p>
                  <p><strong>ঠিকানা:</strong> <?= nl2br(htmlspecialchars($address)) ?></p>
                  <p><strong>মোট বিল (ডেলিভারি সহ):</strong> ৳<?= number_format($total, 2) ?></p>
                </div>
                <h4 style="margin-bottom: 0;">🛍️ অর্ডারকৃত পণ্য:</h4>
                <ul>
                <?php
                  foreach ($cart as $product => $qty) {
                      $unit = $prices[$product] ?? 0;
                      echo "<li>" . htmlspecialchars($product) . " - <strong>{$qty} টি</strong> (৳" . number_format($unit) . " × $qty = ৳" . number_format($unit * $qty) . ")</li>";
                  }
                ?>
                </ul>
                <div class='instructions'>
                  ⏳ ২৪ ঘন্টার মধ্যে আপনার অর্ডার কনফার্ম করা হবে।<br>
                  📞 তথ্য ভুল থাকলে কল করুন: <strong>+8801831724260</strong>
                </div>
                <a class="btn-home" href="index.php">🏠 হোমে ফিরুন</a>
              <?php
            } else {
                echo "<h3>❌ অর্ডার সংরক্ষণে সমস্যা হয়েছে।</h3>";
            }
        } else {
            echo "<h3>❌ পেমেন্ট ইনসার্ট করতে সমস্যা হয়েছে।</h3>";
        }
    } else {
        echo "<h3>❌ অনুগ্রহ করে সব তথ্য সঠিকভাবে পূরণ করুন।</h3>";
    }
    $conn->close();
    ?>
  </div>
</body>
</html>
