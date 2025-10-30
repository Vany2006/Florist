<?php
session_start();
include'config/database.php';
// Redirect jika belum login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];

// Inisialisasi history order jika belum ada
if (!isset($_SESSION['order_history'])) {
    $_SESSION['order_history'] = [];
}

// Untuk testing: menambahkan order terakhir ke history (dari payment.php)
if (isset($_SESSION['order_total'])) {
    $new_order = [
        'items' => $_SESSION['cart'],
        'subtotal' => $_SESSION['cart_subtotal'],
        'shipping' => $_SESSION['cart_shipping'],
        'tax' => $_SESSION['cart_tax'],
        'total' => $_SESSION['cart_total'],
        'payment_method' => $_SESSION['payment_method'] ?? '',
        'payment_option' => $_SESSION['payment_option'] ?? '',
        'date' => date('d M Y H:i:s')
    ];

    $_SESSION['order_history'][] = $new_order;

    // Hapus data sementara cart/payment
    unset($_SESSION['cart'], $_SESSION['cart_subtotal'], $_SESSION['cart_shipping'], $_SESSION['cart_tax'], $_SESSION['cart_total'], $_SESSION['payment_method'], $_SESSION['payment_option']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>History Order - Bloomify</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-ivory font-sans">

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="font-serif text-3xl font-bold text-charcoal mb-6">History Order</h1>

    <?php if(empty($_SESSION['order_history'])): ?>
        <p class="text-gray-600">Belum ada order.</p>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach(array_reverse($_SESSION['order_history']) as $order): ?>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between mb-3">
                    <h2 class="font-semibold text-xl text-charcoal">Order tanggal: <?php echo $order['date']; ?></h2>
                    <span class="text-gray-500"><?php echo ucfirst(str_replace('_',' ',$order['payment_method'])); ?></span>
                </div>

                <!-- Daftar item -->
                <div class="space-y-2">
                    <?php foreach($order['items'] as $item): ?>
                    <div class="flex items-center space-x-4 py-2 border-b border-gray-100">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" class="w-16 h-16 object-cover rounded-lg">
                        <div class="flex-1">
                            <h4 class="font-semibold text-charcoal"><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p class="text-gray-500 text-sm">Qty: <?php echo $item['quantity']; ?></p>
                            <p class="text-rose-gold font-semibold">Rp <?php echo number_format($item['price'], 3, ',', '.'); ?></p>
                        </div>
                        <div class="font-semibold text-gray-700">
                            Rp <?php echo number_format($item['price'] * $item['quantity'], 3, ',', '.'); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Total -->
                <div class="border-t border-gray-200 pt-3 space-y-2 mt-3">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp<?php echo number_format($order['subtotal'], 3, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span>Rp<?php echo number_format($order['shipping'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Tax</span>
                        <span>Rp<?php echo number_format($order['tax'], 3, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between text-lg font-bold text-rose-gold">
                        <span>Total</span>
                        <span>Rp<?php echo number_format($order['total'], 3, ',', '.'); ?></span>
                    </div>
                </div>

                
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>