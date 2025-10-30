<?php
session_start();
include'config/database.php';
// Redirect jika belum login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// Redirect jika cart kosong
if (empty($_SESSION['cart'])) {
    header('Location: home.php');
    exit();
}

$user = $_SESSION['user'];

// Hitung subtotal, shipping, tax, total
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = $subtotal > 0 ? 10000 : 0;
$tax = $subtotal * 0.1; // 10% tax
$total = $subtotal + $shipping + $tax;

$subtotal = $_SESSION['cart_subtotal'];
$shipping = $_SESSION['cart_shipping'];
$tax = $_SESSION['cart_tax'];
$total = $_SESSION['cart_total'];


// Handle form pembayaran
if (isset($_POST['pay'])) {
    if (isset($_POST['payment_method'])) {
        $_SESSION['payment_method'] = $_POST['payment_method'];
        $_SESSION['payment_option'] = $_POST['payment_option'] ?? '';
        $_SESSION['order_total'] = $total;

        header('Location: history_order.php');
        exit();
    } else {
        $error = "Pilih metode pembayaran terlebih dahulu.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment - Bloomify</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-ivory font-sans">

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="font-serif text-3xl font-bold text-charcoal mb-6">Payment</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Payment Options -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 space-y-6">
            <?php if(isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <h2 class="font-semibold text-xl mb-3">Pilih Metode Pembayaran</h2>

                <!-- Pilih Bank -->
                <div class="mb-4">
                    <p class="font-semibold text-charcoal mb-2">Bank Transfer</p>
                    <select name="payment_option" class="w-full border rounded px-3 py-2">
                        <option value="">-- Pilih Bank --</option>
                        <option value="BCA">BCA</option>
                        <option value="Mandiri">Mandiri</option>
                        <option value="BNI">BNI</option>
                    </select>
                    <label class="mt-2 inline-flex items-center cursor-pointer">
                        <input type="radio" name="payment_method" value="bank_transfer" class="mr-2"> Pilih Bank Transfer
                    </label>
                </div>

                <!-- Pilih E-Wallet -->
                <div class="mb-4">
                    <p class="font-semibold text-charcoal mb-2">E-Wallet</p>
                    <select name="payment_option" class="w-full border rounded px-3 py-2">
                        <option value="">-- Pilih E-Wallet --</option>
                        <option value="Gopay">Gopay</option>
                        <option value="OVO">OVO</option>
                        <option value="Dana">Dana</option>
                    </select>
                    <label class="mt-2 inline-flex items-center cursor-pointer">
                        <input type="radio" name="payment_method" value="e_wallet" class="mr-2"> Pilih E-Wallet
                    </label>
                </div>

                <button type="submit" name="pay" 
                        class="w-full bg-gradient-to-r from-pink-500 to-pink-500 text-white py-3 rounded-xl font-semibold hover:shadow-lg mt-4">
                    Bayar Rp<?php echo number_format($total, 3, ',', '.'); ?>
                </button>
            </form>

            <!-- Lokasi user -->
            <div class="mt-6 bg-gray-50 p-4 rounded">
                <h3 class="font-semibold mb-2">Lokasi Anda Saat Ini</h3>
                <p id="location" class="text-gray-600">Klik tombol di bawah untuk menampilkan lokasi</p>
                <button onclick="getLocation()" class="mt-2 bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">Tampilkan Lokasi</button>
            </div>
        </div>

        <!-- Order Summary (sama seperti cart.php) -->
        <div class="lg:col-span-1 bg-white rounded-xl shadow-sm p-6 sticky top-24">
            <h3 class="font-serif text-xl font-bold text-charcoal mb-4">Order Summary</h3>
            <div class="space-y-6">
                <?php foreach ($_SESSION['cart'] as $item): ?>
                <div class="flex items-center space-x-4 py-2 border-b border-gray-100">
                    <!-- Image -->
                    <img src="<?php echo htmlspecialchars($item['image']); ?>" class="w-16 h-16 object-cover rounded-lg">

                    <!-- Name & Price -->
                    <div class="flex-1">
                        <h4 class="font-serif font-semibold text-charcoal"><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p class="text-rose-gold font-semibold">
                            Rp <?php echo number_format($item['price'], 3, ',', '.'); ?>
                        </p>
                        <p class="text-gray-500 text-sm">Qty: <?php echo $item['quantity']; ?></p>
                    </div>

                    <!-- Subtotal per item -->
                    <div class="font-semibold text-gray-700">
                        Rp <?php echo number_format($item['price'] * $item['quantity'], 3, ',', '.'); ?>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Total Summary -->
                <div class="border-t border-gray-200 pt-3 space-y-2">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp<?php echo number_format($subtotal, 3, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span>Rp<?php echo number_format($shipping, 0, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Tax</span>
                        <span>Rp<?php echo number_format($tax, 3, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between text-lg font-bold text-rose-gold">
                        <span>Total</span>
                        <span>Rp<?php echo number_format($total, 3, ',', '.'); ?></span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position){
            document.getElementById('location').innerText = 
                "Latitude: " + position.coords.latitude + 
                ", Longitude: " + position.coords.longitude;
        }, function(error){
            document.getElementById('location').innerText = "Tidak bisa mendapatkan lokasi.";
        });
    } else {
        document.getElementById('location').innerText = "Geolocation tidak didukung oleh browser Anda.";
    }
}
</script>
</body>
</html>