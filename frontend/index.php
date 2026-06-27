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
    <title>نظام إدارة صيانة السيارات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-slate-900 text-white">
        <h1 class="text-3xl font-bold">نظام إدارة صيانة السيارات</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900 text-white">
        <h2 class="text-2xl font-bold">مرحباً بكم في نظام إدارة صيانة السيارات</h2>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900 text-white">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php
            // Fetch stats dynamically via Javascript API calls from the backend files
            $stats = json_decode(file_get_contents('stats.json'), true);
            ?>
            <div class="glassmorphism-card bg-white text-slate-900 p-4">
                <h2 class="text-lg font-bold">إجمالي السيارات</h2>
                <p class="text-3xl font-bold"><?= $stats['total_cars'] ?></p>
            </div>
            <div class="glassmorphism-card bg-white text-slate-900 p-4">
                <h2 class="text-lg font-bold">إجمالي المشكلات</h2>
                <p class="text-3xl font-bold"><?= $stats['total_problems'] ?></p>
            </div>
            <div class="glassmorphism-card bg-white text-slate-900 p-4">
                <h2 class="text-lg font-bold">إجمالي المهندسين</h2>
                <p class="text-3xl font-bold"><?= $stats['total_engineers'] ?></p>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4 bg-slate-900 text-white">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="cars.php" class="glassmorphism-card bg-white text-slate-900 p-4 hover:bg-slate-100">
                <h2 class="text-lg font-bold">السيارات</h2>
            </a>
            <a href="problems.php" class="glassmorphism-card bg-white text-slate-900 p-4 hover:bg-slate-100">
                <h2 class="text-lg font-bold">المشكلات</h2>
            </a>
            <a href="engineers.php" class="glassmorphism-card bg-white text-slate-900 p-4 hover:bg-slate-100">
                <h2 class="text-lg font-bold">المهندسين</h2>
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        axios.get('stats.php')
            .then(response => {
                const stats = response.data;
                document.querySelector('.total-cars').textContent = stats.total_cars;
                document.querySelector('.total-problems').textContent = stats.total_problems;
                document.querySelector('.total-engineers').textContent = stats.total_engineers;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>



// stats.php
<?php
// Fetch stats from database
$stats = array(
    'total_cars' => 10,
    'total_problems' => 20,
    'total_engineers' => 5
);
echo json_encode($stats);
?>



// stats.json
{
    "total_cars": 10,
    "total_problems": 20,
    "total_engineers": 5
}


Note: You need to replace the `stats.php` file with your actual database query to fetch the stats. Also, make sure to update the `stats.json` file with the actual stats data.