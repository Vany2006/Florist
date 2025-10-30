<?php
session_start();
include'config/database.php';

// Redirect jika user belum login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];
?>

<?php
session_start();
session_unset();    // Hapus semua variabel session
session_destroy();  // Hancurkan session
header("Location: login.php"); // Arahkan kembali ke login
exit();
?>

<?php
// Inisialisasi cart jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart dari home page
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    
    // Cek apakah product sudah ada di cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] += 1;
            $found = true;
            break;
        }
    }
    
    // Jika belum ada, tambahkan product baru
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'image' => $product_image,
            'quantity' => 1
        ];
    }
    
    header('Location: home.php?added=true');
    exit();
}

// Data Type Flowers 
$Type_Flowers = [
    [
        'id' => 1,
        'name' => 'Roses',
    ],
    [
        'id' => 2,
        'name' => 'Tulips',
    ],
    [
        'id' => 3,
        'name' => 'Sunflower',
    ]
];

 // Simulasi data produk 1
$categories1 = [
    [
        'id' => 1,
        'name' => 'Red Roses',
        'price' => '250.000',
        'stock' => '10',
        'description' => 'Bunga mawar merah segar melambangkan cinta dan kasih sayang',
        'image' => 'https://i.pinimg.com/1200x/04/10/9f/04109fe5cd3806134d3d090ae79ab2c9.jpg',
    ],
    [
        'id' => 2,
        'name' => 'White Roses',
        'price' => '260.000',
        'stock' => '15',
        'description' => 'Bunga mawar putih melambangkan kemurnian dan ketulusan',
        'image' => 'https://i.pinimg.com/1200x/d4/91/96/d49196a1fe51ee5b6726b89420aef0d4.jpg',
    ],
    [
        'id' => 3,
        'name' => 'Pink Roses',
        'price' => '270.000',
        'stock' => '20',
        'description' => 'Bunga mawar pink lembut melambangkan rasa kagum dan kasih sayang',
        'image' => 'https://i.pinimg.com/736x/31/41/80/314180523959d11d7346a131de6b83b5.jpg',
    ]
    ];


         // Simulasi data produk
$categories2 = [
     [
        'id' => 4,
        'name' => 'White Tulips',
        'price' => '400.000',
        'stock' => '25',
        'description' => 'Tulip putih melambangkan kemurnian, keikhlasan, dan ketulusan hati',
        'image' => 'https://i.pinimg.com/1200x/33/0c/14/330c14b8f614a8b28b77fb38c5ceb8fc.jpg',
    ],
    [
        'id' => 5,
        'name' => 'Pink Tulips',
        'price' => '450.000',
        'stock' => '30',
        'description' => 'Tulip pink melambangkan cinta sejati, gairah, dan kekuatan emosi',
        'image' => 'https://i.pinimg.com/1200x/10/7b/82/107b823ec220e73f973c14df23869bbc.jpg',
    ],
    [
        'id' => 6,
        'name' => 'Purple Tulips',
        'price' => '500.000',
        'stock' => '35',
        'description' => 'Tulip ungu melambangkan kemewahan, Sering digunakan untuk, keanggunan',
        'image' => 'https://i.pinimg.com/736x/41/f3/58/41f358be67b9c4f8ce53e73cfcedd0e4.jpg',
    ]
    ];

     // Simulasi data produk
$categories3 = [
    [
        'id' => 7,
        'name' => 'Mini Sunflower',
        'price' => '70.000',
        'stock' => '40',
        'description' => 'Bunga matahari ukuran mini memiliki ukuran kecil dan lucu, sebagai hadiah manis pertemanan',
        'image' => 'https://i.pinimg.com/736x/fc/84/ec/fc84eca69132de9d5191a1556b6205cc.jpg',
    ],
    [
        'id' => 8,
        'name' => 'Medium Sunflower',
        'price' => '150.000',
        'stock' => '45',
        'description' => 'Bunga matahari ukuran medium ideal untuk berbagi pada hari spesial',
        'image' => 'https://i.pinimg.com/736x/40/10/ca/4010cad7b06f51aa320a9cc27737b068.jpg',
    ],
    [
        'id' => 9,
        'name' => 'Big Bouquet Sunflower',
        'price' => '350.000',
        'stock' => '50',
        'description' => 'Bunga matahari besar memancarkan kehangatan, cocok sebagai hadiah untuk orang spesial',
        'image' => 'https://i.pinimg.com/736x/fc/f5/b9/fcf5b975455a337612fecb218ddc0d22.jpg',
    ]
    ];

  
// Hitung total items di cart
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Bloomify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'rose-gold': '#e11d48',
                        'dusty-rose': '#D8A7B1',
                        'ivory': '#FFFFF0',
                        'charcoal': '#36454F',
                        'pink': {
                            50: '#fdf2f8',
                            100: '#fce7f3',
                            500: '#ec4899',
                            600: '#db2777',
                            700: '#be185d',
                            800: '#9d174d'
                        }
                    },
                    fontFamily: {
                        'serif': ['Playfair Display', 'serif'],
                        'sans': ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite'
                    }
                }
            }
        }
    </script>
    </head>

    <!-- Navigation -->
    <nav class="nav-blur shadow-sm sticky top-0 z-50 border-b border-pink-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-rose-gold to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-spa text-white text-lg"></i>
                    </div>
                    <span class="font-serif text-2xl font-bold bg-gradient-to-r from-rose-gold to-pink-600 bg-clip-text text-transparent">
                        Bloomify
                    </span>
                </div>
                
                <div class="flex items-center space-x-6">
                    <!-- Cart Icon -->
                    <a href="cart.php" class="relative text-gray-600 hover:text-rose-gold transition-all duration-300 group">
                        <div class="p-2 rounded-lg group-hover:bg-pink-50 transition-colors">
                            <i class="fas fa-shopping-cart text-lg"></i>
                        </div>
                        <?php if ($cart_count > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-rose-gold text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-bounce-gentle shadow-lg">
                            <?php echo $cart_count; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                    
                    <!-- User Profile -->
                    <div class="flex items-center space-x-3">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($user['name']); ?></p>
                            <p class="text-xs text-gray-500">Gold Member</p>
                        </div>
                        <div class="relative group">
                            <img src="avatar.png" 
                                 alt="Avatar.png" 
                                 class="w-10 h-10 rounded-full border-2 border-rose-gold shadow-lg cursor-pointer hover:border-pink-600 transition-all duration-300">
                            
                            <!-- Dropdown Menu -->
                            <div class="absolute right-0 mt-3 w-56 bg-white/95 backdrop-blur-lg rounded-2xl shadow-xl py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 border border-pink-100">
                                <a href="account.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-pink-50 hover:text-rose-600 transition-colors">
                                    <i class="fas fa-user-circle mr-3 text-rose-gold"></i>
                                    <span>My Profile</span>
                                </a>
                                <a href="history_order.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-pink-50 hover:text-rose-600 transition-colors">
                                    <i class="fas fa-receipt mr-3 text-rose-gold"></i>
                                    <span>My Orders</span>
                                </a>
                                <div class="border-t border-gray-100 my-2"></div>
                                <a href="login.php" class="flex items-center px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt mr-3"></i>
                                    <span>Sign Out</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Success Message -->
    <?php if (isset($_GET['added']) && $_GET['added'] == 'true'): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 animate-fade-in">
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl flex items-center space-x-3 shadow-lg">
            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-white text-sm"></i>
            </div>
            <div class="flex-1">
                <p class="font-semibold">Successfully added to cart!</p>
                <p class="text-sm text-green-600">Item has been added to your shopping cart</p>
            </div>
            <a href="cart.php" class="bg-green-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-600 transition-colors text-sm">
                View Cart
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="gradient-bg py-16 lg:py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-pink-200/20 to-rose-300/10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex flex-col lg:flex-row items-center justify-between">
                <div class="lg:w-1/2 mb-12 lg:mb-0 text-center lg:text-left animate-slide-up">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/80 backdrop-blur-sm border border-pink-200 text-pink-700 text-sm font-semibold mb-6 shadow-sm">
                        <i class="fas fa-sparkles mr-2"></i>
                      Home
                    </div>
                    
                    <h1 class="font-serif text-4xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        Hello, <span class="bg-gradient-to-r from-rose-gold to-pink-600 bg-clip-text text-transparent"><?php echo htmlspecialchars(explode(' ', $user['name'])[0]); ?>!</span>
                    </h1>
                    
                    <p class="text-xl text-gray-600 mb-8 max-w-2xl leading-relaxed">
                     Florist Website of your choice, explore your best flowers to share with your special. 
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#categories" class="bg-gradient-to-r from-rose-gold to-pink-600 text-white px-8 py-4 rounded-2xl font-semibold hover:shadow-xl transition-all duration-300 hover:scale-105 flex items-center justify-center">
                            <i class="fas fa-shopping-bag mr-3"></i>
                            Start Shopping
                        </a>
                        <a href="cart.php" class="border-2 border-rose-gold text-rose-gold px-8 py-4 rounded-2xl font-semibold hover:bg-rose-gold hover:text-white transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-shopping-cart mr-3"></i>
                            View Cart (<?php echo $cart_count; ?>)
                        </a>
                    </div>
                </div>
                
                <div class="lg:w-1/2 flex justify-center animate-fade-in">
                    <div class="relative">
                        <div class="w-80 h-80 bg-gradient-to-br from-rose-gold to-pink-600 rounded-full flex items-center justify-center shadow-2xl">
                            <i class="fas fa-spa text-white text-8xl opacity-90"></i>
                        </div>
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-star text-white text-2xl"></i>
                        </div>
                        <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-green-400 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-leaf text-white text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 🌷 Header Judul -->
<header style="
  text-align: center;
  padding: 40px 0;
  background: linear-gradient(to right, #db2777);
  color: white;
  font-family: 'Poppins', sans-serif;
  letter-spacing: 2px;
  box-shadow: 0 4px 10px rgba(255, 105, 180, 0.3);
">
  <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 10px;">
    🌸 Type Flowers 🌸
    </h1>
</header>

<header>
   <!-- Type Flower -->
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
      <?php foreach ($Type_Flowers as $product): ?>
      <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-pink-300 transition-all duration-300">
      
        <div class="p-6">
          <h3 class="font-serif text-xl font-semibold text-pink-800 mb-3">
            <?php echo htmlspecialchars($product['name']); ?>
          </h3>

          <!-- Tampilan warna bunga -->
          <div id="color-<?php echo strtolower($product['name']); ?>" 
               class="color-display text-lg font-medium text-pink-600 mb-4">
            Default
          </div>

          <!-- Tombol ganti warna -->
          <button type="button" 
                  class="bg-pink-500 hover:bg-pink-400 text-white font-bold py-2 px-4 rounded-full shadow-md transition-all duration-200"
                  onclick="swapColor('<?php echo strtolower($product['name']); ?>')">
            Click
          </button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
      </div>
      </div>
</section>

<style>
.color-display {
  transition: opacity 0.3s ease;
}
</style>

<script>
const flowerColors = {
  roses: ['Pink', 'Red', 'White'],
  tulips: ['Purple', 'White', 'Pink'],
  sunflower: ['Mini', 'Medium', 'Big'],
};

const currentIndex = {};

function swapColor(flower) {
  if (!currentIndex[flower]) currentIndex[flower] = 0;
  const colors = flowerColors[flower] || ['Pink']; // default kalau belum ada list
  currentIndex[flower] = (currentIndex[flower] + 1) % colors.length;
  const newColor = colors[currentIndex[flower]];

  const colorDisplay = document.getElementById(color-${flower});
  if (colorDisplay) {
    colorDisplay.style.opacity = 0;
    setTimeout(() => {
      colorDisplay.textContent = newColor;
      colorDisplay.style.opacity = 1;
    }, 200);
  }
}
</script>


<!-- 🌷 Header Judul -->
<header style="
  text-align: center;
  padding: 40px 0;
  background: linear-gradient(to right, #db2777);
  color: white;
  font-family: 'Poppins', sans-serif;
  letter-spacing: 2px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
">
  <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 10px;">
    🌸 Categories 🌸
  </h1>
  <p style="font-size: 1.1rem; font-weight: 400; opacity: 0.9;">
    Explore bouquet your choice  
  </p>
</header>

                 <!-- categories1 -->
    <section id="categories" class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-bold text-charcoal mb-8">Roses</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($categories1 as $product): ?>
                <div class="bg-pink-500 rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-all">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         <p><?= htmlspecialchars($product['description']); ?></p>
<?php if ($product['stock'] > 0): ?>
        <p class="text-sm text-white mb-4">
            Total <?= htmlspecialchars($product['stock']); ?> Stock
        </p>
    <?php else: ?>
        <p class="text-sm text-red-500 font-semibold mb-4">
            Stock habis
        </p>
    <?php endif; ?>

                          
<section>
                    <div class="p-6">
                        </span>
                        <h3 class="font-times-new-roman-sans-serif text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-inter-serif text-black">Rp<?php echo number_format($product['price'], 3); ?></span>
                            <form method="POST" class="inline">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                                <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['stock']); ?>">
                                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                <button type="submit" name="add_to_cart" 
                                        class="bg-white text-pink-500 px-4 py-2 rounded-lg hover:bg-dusty-rose transition-colors">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
                </section>

                
                 <!-- categories2 -->
    <section id="categories" class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-bold text-charcoal mb-8">Tulips</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($categories2 as $product): ?>
                <div class="bg-pink-500 rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-all">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                          <p><?= htmlspecialchars($product['description']); ?></p>
<?php if ($product['stock'] > 0): ?>
        <p class="text-sm text-white mb-4">
            Total <?= htmlspecialchars($product['stock']); ?> Stock
        </p>
    <?php else: ?>
        <p class="text-sm text-red-500 font-semibold mb-4">
            Stock habis
        </p>
    <?php endif; ?>

                        
                        
                    <div class="p-6">
                        </span>
                        <h3 class="font-times-new-roman-sans-serif text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-inter-serif text-black">Rp<?php echo number_format($product['price'], 3); ?></span>
                            <form method="POST" class="inline">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                                <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                                
                                  <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['stock']); ?>">
                                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                <button type="submit" name="add_to_cart" 
                                        class="bg-white text-pink-500 px-4 py-2 rounded-lg hover:bg-dusty-rose transition-colors">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
                </section>

                
                 <!-- categories3 -->
    <section id="categories" class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-white font-bold text-charcoal mb-8">Sunflower</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($categories3 as $product): ?>
                <div class="bg-pink-500 rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-all">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                      
 <p><?= htmlspecialchars($product['description']); ?></p>
<?php if ($product['stock'] > 0): ?>
        <p class="text-sm text-white mb-4">
            Total <?= htmlspecialchars($product['stock']); ?> Stock
        </p>
    <?php else: ?>
        <p class="text-sm text-red-500 font-semibold mb-4">
            Stock habis
        </p>
    <?php endif; ?>

                        
                    <div class="p-6">
                        </span>
                        <h3 class="font-times-new-roman-sans-serif text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-inter-serif text-black">Rp<?php echo number_format($product['price'], 3); ?></span>
                            <form method="POST" class="inline">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                                <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                                  <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['stock']); ?>">
                                  
                                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                <button type="submit" name="add_to_cart" 
                                        class="bg-white text-pink-500 px-4 py-2 rounded-lg hover:bg-dusty-rose transition-colors">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
                </section>

              

    <!-- Quick Actions -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
    
                <a href="cart.php" class="bg-pink-500 p-6 rounded-xl text-center hover:shadow-lg transition-all group">
                    <i class="fas fa-shopping-cart text-white text-2xl mb-3 group-hover:scale-110 transition-transform"></i>
                    <p class="font-semibold">My Cart</p>
                </a>
                <a href="history_order.php" class="bg-pink-500 p-6 rounded-xl text-center hover:shadow-lg transition-all group">
                    <i class="fas fa-receipt text-white text-2xl mb-3 group-hover:scale-110 transition-transform"></i>
                    <p class="font-semibold">My Orders</p>
                </a>
             <a href="login.php" class="flex items-center px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
    <i class="fas fa-sign-out-alt mr-3"></i>
    <span>Sign Out</span>
</a>

            </div>
        </div>
    </section>
</body>
</html>
