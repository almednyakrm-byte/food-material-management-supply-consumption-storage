**edit_إمدادات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via AJAX
$js = "
<script>
    $(document).ready(function() {
        $.ajax({
            type: 'GET',
            url: '../backend/إمدادات.php?id=" . $id . "',
            dataType: 'json',
            success: function(data) {
                $('#edit_إمدادات_form input[name=name]').val(data.name);
                $('#edit_إمدادات_form input[name=quantity]').val(data.quantity);
                $('#edit_إمدادات_form input[name=price]').val(data.price);
            }
        });
    });
</script>
";

// Include header and JS
include 'header.php';
echo $js;

?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Edit إمدادات</h2>
    <form id="edit_إمدادات_form" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-900">Name:</label>
            <input type="text" name="name" id="name" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 transition duration-500 ease-in-out transform border border-gray-400 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
        </div>
        <div>
            <label for="quantity" class="block text-sm font-medium text-slate-900">Quantity:</label>
            <input type="number" name="quantity" id="quantity" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 transition duration-500 ease-in-out transform border border-gray-400 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
        </div>
        <div>
            <label for="price" class="block text-sm font-medium text-slate-900">Price:</label>
            <input type="number" name="price" id="price" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 transition duration-500 ease-in-out transform border border-gray-400 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
        </div>
        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white transition duration-500 ease-in-out transform bg-indigo-500 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-1 focus:ring-indigo-500">Save Changes</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#edit_إمدادات_form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/إمدادات.php',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(data) {
                    if (data.success) {
                        window.location.href = 'list_إمدادات.php';
                    } else {
                        alert('Error updating record');
                    }
                }
            });
        });
    });
</script>

<?php
include 'footer.php';
?>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit إمدادات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
</head>
<body>


**footer.php**

</body>
</html>


**backend/إمدادات.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    die('Invalid ID');
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Get ID
$id = $_GET['id'];

// Get existing record details
$stmt = $conn->prepare("SELECT * FROM إمدادات WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch record details
$row = $result->fetch_assoc();

// Update record
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE إمدادات SET name = ?, quantity = ?, price = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $quantity, $price, $id);
    $stmt->execute();

    // Return success message
    echo json_encode(['success' => true]);
} else {
    // Return record details
    echo json_encode($row);
}

// Close connection
$conn->close();
?>