**create_إمدادات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'nav.php';

?>

<div class="container mx-auto p-4 pt-6 mt-6">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-slate-900 font-bold text-lg mb-4">إضافة إمدادات جديدة</h2>
        <form id="create-supplies-form">
            <div class="mb-4">
                <label for="name" class="text-slate-900 font-bold">اسم الإمداد:</label>
                <input type="text" id="name" name="name" class="w-full p-2 mb-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="description" class="text-slate-900 font-bold">وصف الإمداد:</label>
                <textarea id="description" name="description" class="w-full p-2 mb-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
            </div>
            <div class="mb-4">
                <label for="quantity" class="text-slate-900 font-bold">كمية الإمداد:</label>
                <input type="number" id="quantity" name="quantity" class="w-full p-2 mb-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="supplier" class="text-slate-900 font-bold">المورد:</label>
                <input type="text" id="supplier" name="supplier" class="w-full p-2 mb-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">إضافة إمدادات</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-supplies-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/إمدادات.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_إمدادات.php';
                    } else {
                        alert('Error adding supplies');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**إمدادات.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate form data
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $quantity = filter_var($_POST['quantity'], FILTER_SANITIZE_NUMBER_INT);
    $supplier = filter_var($_POST['supplier'], FILTER_SANITIZE_STRING);

    // Insert data into database
    $query = "INSERT INTO إمدادات (name, description, quantity, supplier) VALUES ('$name', '$description', '$quantity', '$supplier')";
    $result = mysqli_query($conn, $query);

    // Check if data is inserted successfully
    if ($result) {
        echo 'success';
    } else {
        echo 'Error adding supplies';
    }
}
?>


Note: This code assumes you have a `db.php` file that establishes a connection to your database and a `header.php`, `nav.php`, and `footer.php` files that include the HTML header, navigation, and footer respectively. You'll need to modify the code to fit your specific database schema and file structure.