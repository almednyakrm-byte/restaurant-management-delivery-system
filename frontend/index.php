<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المطاعم والتوصيلات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-center items-center h-screen">
        <div class="glassmorphism-card w-1/2 p-4">
            <h1 class="text-3xl font-bold text-emerald-600 mb-4">نظام إدارة المطاعم والتوصيلات</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            <div class="mt-8">
                <h2 class="text-2xl font-bold text-emerald-600 mb-4">إحصائيات</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="glassmorphism-card p-4">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">الطلبات</h3>
                        <p id="orders-count" class="text-lg font-bold text-teal-500"></p>
                    </div>
                    <div class="glassmorphism-card p-4">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">المطاعم</h3>
                        <p id="restaurants-count" class="text-lg font-bold text-teal-500"></p>
                    </div>
                    <div class="glassmorphism-card p-4">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">التوصيلات</h3>
                        <p id="deliveries-count" class="text-lg font-bold text-teal-500"></p>
                    </div>
                </div>
            </div>
            <div class="mt-8">
                <h2 class="text-2xl font-bold text-emerald-600 mb-4">الروابط السريعة</h2>
                <ul class="flex justify-center items-center gap-4">
                    <li><a href="orders.php" class="text-lg font-bold text-emerald-600 hover:text-teal-500">الطلبات</a></li>
                    <li><a href="restaurants.php" class="text-lg font-bold text-emerald-600 hover:text-teal-500">المطاعم</a></li>
                    <li><a href="deliveries.php" class="text-lg font-bold text-emerald-600 hover:text-teal-500">التوصيلات</a></li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('orders-count').innerText = data.orders_count;
                document.getElementById('restaurants-count').innerText = data.restaurants_count;
                document.getElementById('deliveries-count').innerText = data.deliveries_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a JavaScript API call to fetch stats from the backend. The stats are then displayed on the dashboard. The logout button redirects to the logout.php page. The quick links to manage modules are also included. The color palette used is emerald-600 and teal-500. The design uses a glassmorphism card layout for a premium feel.