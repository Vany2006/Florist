<?php
session_start();
include'config/database.php';

$user = $_SESSION['user'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>account - Bloomify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <img alt="Bloomify logo" class="w-8 h-8 rounded-full mr-2" src="avatar.png"/>
                    <h1 class="text-2xl font-bold text-pink-600">Bloomify</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="home.php" class="text-gray-600 hover:text-pink-600">Home</a>
                    <a href="login.php" class="text-gray-600 hover:text-pink-600">Logout</a>
                </div>
            </div>
</div>

<?php
// Data User
$default_user = [
    'id' => '1',
    'name' => 'WaranisVany',
    'email' => 'WaranisVany@gmail.com',
    'password' => password_hash('password123', PASSWORD_DEFAULT),
    'phone' => '+62 812-3456-7890',
    'address' => 'Jl. Kukusan 3 UI',
    'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150&h=150&fit=crop&crop=face',
    'join_date' => '2024-01-15',
    'membership' => 'Gold Member',
    'points' => 1250
];


// Data order history
$order_history = [
    [
        'id' => 'ORD-001',
        'date' => '2024-01-15',
        'items' => 'Sunflower Beauty Bouquet',
        'total' => 250000,
        'status' => 'Delivered',
        'status_color' => 'bg-green-100 text-green-800'
    ],
    [
        'id' => 'ORD-002',
        'date' => '2024-01-10',
        'items' => 'Rose Elegance, Tulips Pink Luxury',
        'total' => 850000,
        'status' => 'Processing',
        'status_color' => 'bg-yellow-100 text-yellow-800'
    ]
];
?>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'rose-gold': '#e11d48',
                        'dusty-rose': '#D8A7B1',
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
                    }
                }
            }
        }
    </script>
    <style>
        .profile-card {
            transition: all 0.3s ease;
        }
        .profile-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(225, 29, 72, 0.15);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">


                
         
<!-- User Information Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 profile-card">
    <div class="p-6 border-b border-gray-100">
        <h2 class="font-serif text-xl font-semibold text-gray-800 flex items-center">
            <i class="fas fa-user-cog text-pink-600 mr-3"></i>
            Account Details
        </h2>
    </div>
    <div class="p-6">
        <div class="overflow-hidden">
            <table class="w-full">
                <tbody class="divide-y divide-gray-200">
                    <!-- ID -->
                    <tr class="hover:bg-pink-50 transition-colors duration-200">
                        <td class="py-4 px-4 text-sm font-medium text-gray-500 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-id-card text-blue-500 mr-3"></i>
                                User ID
                            </div>
                        </td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-800">
                            <?php echo htmlspecialchars($default_user['id']); ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-400 text-right">
                            Unique Identifier
                        </td>
                    </tr>

                    <!-- Name -->
                    <tr class="hover:bg-pink-50 transition-colors duration-200">
                        <td class="py-4 px-4 text-sm font-medium text-gray-500 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-user text-green-500 mr-3"></i>
                                Full Name
                            </div>
                        </td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-800">
                            <?php echo htmlspecialchars($default_user['name']); ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-400 text-right">
                            Display Name
                        </td>
                    </tr>

                    <!-- Email -->
                    <tr class="hover:bg-pink-50 transition-colors duration-200">
                        <td class="py-4 px-4 text-sm font-medium text-gray-500 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-purple-500 mr-3"></i>
                                Email Address
                            </div>
                        </td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-800">
                            <?php echo htmlspecialchars($default_user['email']); ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-400 text-right">
                            Login Email
                        </td>
                    </tr>

                    <!-- Password -->
                    <tr class="hover:bg-pink-50 transition-colors duration-200">
                        <td class="py-4 px-4 text-sm font-medium text-gray-500 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-lock text-red-500 mr-3"></i>
                                Password
                            </div>
                        </td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-800">
                            ••••••••
                        </td>
                        <td class="py-4 px-4 text-right">
                            <button class="text-pink-600 hover:text-pink-700 text-xs font-semibold">
                                Change
                            </button>
                        </td>
                    </tr>

                    <!-- Phone -->
                    <tr class="hover:bg-pink-50 transition-colors duration-200">
                        <td class="py-4 px-4 text-sm font-medium text-gray-500 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-phone text-orange-500 mr-3"></i>
                                Phone Number
                            </div>
                        </td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-800">
                            <?php echo htmlspecialchars($default_user['phone']); ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-400 text-right">
                            Contact Number
                        </td>
                    </tr>

                    <!-- Address -->
                    <tr class="hover:bg-pink-50 transition-colors duration-200">
                        <td class="py-4 px-4 text-sm font-medium text-gray-500 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-indigo-500 mr-3"></i>
                                Address
                            </div>
                        </td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-800">
                            <?php echo htmlspecialchars($default_user['address']); ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-400 text-right">
                            Shipping Address
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

      
      

                <!-- Order History -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 profile-card">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="font-serif text-xl font-semibold text-gray-800 flex items-center">
                            <i class="fas fa-receipt text-pink-600 mr-3"></i>
                            Recent Orders
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <?php foreach ($order_history as $order): ?>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-pink-50 transition-colors duration-300">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <h3 class="font-semibold text-gray-800"><?php echo $order['id']; ?></h3>
                                        <span class="text-sm text-gray-500"><?php echo date('M d, Y', strtotime($order['date'])); ?></span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-2"><?php echo $order['items']; ?></p>
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-pink-600">Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></span>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $order['status_color']; ?>">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="text-center mt-6">
                            <a href="orders.php" class="text-pink-600 hover:text-pink-700 font-semibold flex items-center justify-center">
                                View All Orders <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            

                <!-- Account Preferences -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 profile-card">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="font-serif text-xl font-semibold text-gray-800 flex items-center">
                            <i class="fas fa-cog text-pink-600 mr-3"></i>
                            Preferences
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-800">Email Notifications</p>
                                    <p class="text-sm text-gray-500">Receive order updates</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-600"></div>
                                </label>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-800">SMS Notifications</p>
                                    <p class="text-sm text-gray-500">Receive delivery alerts</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-600"></div>
                                </label>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-800">Special Offers</p>
                                    <p class="text-sm text-gray-500">Get promotions and discounts</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loyalty Program -->
                <div class="bg-gradient-to-br from-pink-600 to-rose-600 rounded-2xl p-6 text-white profile-card">
                    <div class="text-center">
                        <i class="fas fa-crown text-2xl mb-4 text-yellow-300"></i>
                        <h3 class="font-serif text-xl font-semibold mb-2">Gold Member</h3>
                        <p class="text-pink-100 text-sm mb-4">You have <?php echo $default_user['points']; ?> loyalty points</p>
                        
                        <div class="w-full bg-white/20 rounded-full h-2 mb-4">
                            <div class="bg-yellow-300 h-2 rounded-full" style="width: 65%"></div>
                        </div>
                        
                        <p class="text-pink-100 text-xs mb-4">650/1000 points to Platinum</p>
                        
                        <button class="w-full bg-white text-pink-600 py-2 rounded-xl font-semibold hover:bg-gray-100 transition-colors duration-300">
                            View Benefits
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center space-x-3 mb-4">
                <img alt="Bloomify logo" class="w-8 h-8 rounded-full" src="logo new.png"/>
                <span class="font-serif text-xl font-bold">Bloomify</span>
            </div>
            <p class="text-gray-400 mb-4">&copy; 2024 Bloomify. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Animasi untuk profile cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.profile-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });
    </script>
</body>
</html>