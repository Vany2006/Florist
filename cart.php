<?php
session_start();
include'config/database.php';
// Redirect ke login jika belum login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];

// Inisialisasi cart jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle update quantity
if (isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            if ($quantity <= 0) {
                // Remove item jika quantity 0
                $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
                    return $item['id'] != $product_id;
                });
            } else {
                $item['quantity'] = $quantity;
            }
            break;
        }
    }
    header('Location: cart.php');
    exit();
}

// Handle remove item
if (isset($_POST['remove_item'])) {
    $product_id = $_POST['product_id'];
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
        return $item['id'] != $product_id;
    });
    header('Location: cart.php');
    exit();
}

// Calculate totals
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = $subtotal > 0 ? 10.00 : 0;
$tax = $subtotal * 0.1; // 10% tax
$total = $subtotal + $shipping + $tax;
?>

<?php
$_SESSION['cart_subtotal'] = $subtotal;
$_SESSION['cart_shipping'] = $shipping;
$_SESSION['cart_tax'] = $tax;
$_SESSION['cart_total'] = $total;
?>

<?php
// Handle form pembayaran
if (isset($_POST['pay'])) {
    if (isset($_POST['payment_method'])) {
        $_SESSION['payment_method'] = $_POST['payment_method'];
        $_SESSION['payment_option'] = $_POST['payment_option'] ?? '';
        $_SESSION['order_total'] = $total;

        header('Location: payment.php');
        exit();
    } else {
        $error = "Pilih metode pembayaran terlebih dahulu.";
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Bloomify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    

    <script>
     
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'rose-gold': '#Ec4899',
                     
                     
                    },
                    fontFamily: {
                        'serif': ['Playfair Display', 'serif'],
                        'sans': ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans bg-ivory min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <a href="home.php" class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-pink-500 to-pink-500  rounded-lg flex items-center justify-center">
                            <i class="fas fa-spa text-white text-sm"></i>
                        </div>
                        <span class="font-serif text-xl font-bold text-charcoal">Bloomify</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="home.php" class="text-gray-600 hover:text-rose-gold transition-colors">
                        <i class="fas fa-home text-lg"></i>
                    </a>
                    <span class="text-gray-700"><?php echo htmlspecialchars($user['name']); ?></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Cart Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-8">
            <h1 class="font-serif text-3xl font-bold text-charcoal">Shopping Cart</h1>
            <a href="home.php" class="text-rose-gold hover:text-dusty-rose transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
            </a>
        </div>

        <?php if (empty($_SESSION['cart'])): ?>
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
            <h2 class="font-serif text-2xl font-bold text-gray-600 mb-4">Your cart is empty</h2>
            <p class="text-gray-500 mb-6">Start adding some beautiful flowers to your cart!</p>
            <a href="home.php" class="bg-rose-gold text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">
                Browse Products
            </a>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

<!-- Cart Items with Image, Name, Price in Rupiah, and Quantity Update -->
<div class="lg:col-span-2">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="space-y-6">
            <?php foreach ($_SESSION['cart'] as $item): ?>
            <div class="flex items-center space-x-4 py-4 border-b border-gray-100">
                
                <!-- Image -->
                <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                     class="w-20 h-20 object-cover rounded-lg">

           <!-- Name & Price -->
<div class="flex-1">
    <h3 class="font-serif text-lg font-semibold text-charcoal">
    </h3>
    <p class="text-rose-gold font-semibold">
        Rp <?php echo number_format($item['price'], 3, ',', '.'); ?>
    </p>
</div>


                <!-- Quantity & Update -->
                <div class="flex items-center space-x-4">
                    <form method="POST" class="flex items-center space-x-2">
                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                       
                     
                        <label class="text-sm text-gray-600">Qty:</label>
                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                               min="0" max="99"
                               class="w-16 px-2 py-1 border border-gray-300 rounded text-center">
                        <button type="submit" name="update_quantity" 
                                class="bg-gray-100 text-gray-600 px-3 py-1 rounded hover:bg-gray-200 transition-colors">
                            Update
                        </button>
                    </form>

                    <!-- Remove Item -->
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                        <button type="submit" name="remove_item" 
                                class="text-red-500 hover:text-red-700 transition-colors">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h3 class="font-serif text-xl font-bold text-charcoal mb-4">Order Summary</h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">Rp<?php echo number_format($subtotal, 3); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-semibold">Rp<?php echo number_format($shipping, 3); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax</span>
                            <span class="font-semibold">Rp<?php echo number_format($tax, 3); ?></span>
                        </div>
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total</span>
                                <span class="text-rose-gold">Rp<?php echo number_format($total, 2); ?></span>
                            </div>
                        </div>
                    </div>

                    <a href="payment.php" 
                       class="w-full bg-gradient-to-r from-pink-500 to-pink-500 text-white py-3 rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:scale-105 block text-center">
                        Proceed to Checkout
                    </a>
                    
                    <p class="text-xs text-gray-500 text-center mt-4">
                        <i class="fas fa-lock mr-1"></i>Secure checkout guaranteed
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>