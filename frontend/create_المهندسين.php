**create_المهندسين.php**

<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require_once '../backend/config.php';

$mod_slug = 'المهندسين';

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1a1a !important;
        }
        .text-indigo-500 {
            color: #6b5ce6 !important;
        }
    </style>
</head>
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">إضافة جديد</h1>
        <form id="create-form" class="bg-white p-4 rounded shadow-md">
            <div class="mb-4">
                <label for="name" class="block text-lg font-bold mb-2">اسم</label>
                <input type="text" id="name" name="name" class="block w-full p-2 border border-gray-400 rounded">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-lg font-bold mb-2">بريد إلكتروني</label>
                <input type="email" id="email" name="email" class="block w-full p-2 border border-gray-400 rounded">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-lg font-bold mb-2">رقم هاتف</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 border border-gray-400 rounded">
            </div>
            <div class="mb-4">
                <label for="address" class="block text-lg font-bold mb-2">عنوان</label>
                <textarea id="address" name="address" class="block w-full p-2 border border-gray-400 rounded"></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/المهندسين.php',
                    data: formData,
                    success: function(response) {
                        if (response == 'success') {
                            window.location.href = 'list_<?= $mod_slug ?>.php';
                        } else {
                            alert('حدث خطأ');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/المهندسين.php**

<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $query = "INSERT INTO المهندسين (name, email, phone, address) VALUES ('$name', '$email', '$phone', '$address')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }
}
?>