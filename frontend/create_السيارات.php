**create_السيارات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include navigation
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-slate-900 text-lg font-bold mb-4">إضافة سيارة جديدة</h2>
        <form id="create-car-form">
            <div class="mb-4">
                <label for="car_name" class="text-slate-900 text-sm font-bold">اسم السيارة:</label>
                <input type="text" id="car_name" name="car_name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="car_model" class="text-slate-900 text-sm font-bold">موديل السيارة:</label>
                <input type="text" id="car_model" name="car_model" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="car_year" class="text-slate-900 text-sm font-bold">سنة الإنتاج:</label>
                <input type="number" id="car_year" name="car_year" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="car_color" class="text-slate-900 text-sm font-bold">لون السيارة:</label>
                <input type="text" id="car_color" name="car_color" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="car_price" class="text-slate-900 text-sm font-bold">سعر السيارة:</label>
                <input type="number" id="car_price" name="car_price" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">إضافة</button>
        </form>
    </div>
</div>

<?php
// Include footer
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-car-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/السيارات.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_السيارات.php';
                    } else {
                        alert('Error adding car');
                    }
                }
            });
        });
    });
</script>


**backend/السيارات.php**

<?php
// Check if form data is sent
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Include database connection
    include 'db.php';

    // Extract form data
    $car_name = $_POST['car_name'];
    $car_model = $_POST['car_model'];
    $car_year = $_POST['car_year'];
    $car_color = $_POST['car_color'];
    $car_price = $_POST['car_price'];

    // Insert data into database
    $query = "INSERT INTO السيارات (car_name, car_model, car_year, car_color, car_price) VALUES ('$car_name', '$car_model', '$car_year', '$car_color', '$car_price')";
    $result = mysqli_query($conn, $query);

    // Check if data is inserted successfully
    if ($result) {
        echo 'success';
    } else {
        echo 'Error adding car';
    }
} else {
    echo 'Invalid request';
}
?>