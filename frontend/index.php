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
    <title>نظام إدارة المواد الغذائية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center py-4">
        <h1 class="text-3xl font-bold text-slate-900">نظام إدارة المواد الغذائية</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center py-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold text-slate-900">مرحباً</h2>
            <p class="text-lg text-gray-600">هذا هو مركز التحكم الرئيسي لنظام إدارة المواد الغذائية.</p>
        </div>
    </div>
    <div class="flex justify-center items-center py-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold text-slate-900">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-slate-900">مواد غذائية</h3>
                    <p class="text-lg text-gray-600" id="food-items-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-slate-900">إمدادات</h3>
                    <p class="text-lg text-gray-600" id="supplies-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-slate-900">تخزين</h3>
                    <p class="text-lg text-gray-600" id="storage-count"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center py-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold text-slate-900">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="py-2">
                    <a href="materials.php" class="text-lg text-gray-600 hover:text-slate-900">مواد غذائية</a>
                </li>
                <li class="py-2">
                    <a href="supplies.php" class="text-lg text-gray-600 hover:text-slate-900">إمدادات</a>
                </li>
                <li class="py-2">
                    <a href="storage.php" class="text-lg text-gray-600 hover:text-slate-900">تخزين</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('food-items-count').textContent = data.foodItemsCount;
                document.getElementById('supplies-count').textContent = data.suppliesCount;
                document.getElementById('storage-count').textContent = data.storageCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a Javascript API call from the backend files.