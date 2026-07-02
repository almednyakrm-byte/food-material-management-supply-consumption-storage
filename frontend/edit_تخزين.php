**edit_تخزين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Validate id
if (!$id) {
    header('Location: list_تخزين.php');
    exit;
}

// Include JavaScript file
include 'edit_تخزين.js';

// Include HTML form
include 'edit_تخزين_form.php';
?>


**edit_تخزين.js**
javascript
// Fetch existing record details via GET
fetch('../backend/تخزين.php?id=<?php echo $id; ?>')
    .then(response => response.json())
    .then(data => {
        // Populate form fields
        document.getElementById('تخزين_name').value = data.name;
        document.getElementById('تخزين_description').value = data.description;
    })
    .catch(error => console.error('Error:', error));


**edit_تخزين_form.php**

<!-- Form -->
<form id="edit_تخزين_form" class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
    <h2 class="text-slate-900 text-lg font-bold mb-4">Edit تخزين</h2>

    <!-- Name -->
    <div class="mb-4">
        <label for="تخزين_name" class="text-slate-900 block mb-2">Name:</label>
        <input type="text" id="تخزين_name" name="name" class="w-full p-2 text-slate-900 border border-slate-300 rounded focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <!-- Description -->
    <div class="mb-4">
        <label for="تخزين_description" class="text-slate-900 block mb-2">Description:</label>
        <textarea id="تخزين_description" name="description" class="w-full p-2 text-slate-900 border border-slate-300 rounded focus:ring-indigo-500 focus:border-indigo-500"></textarea>
    </div>

    <!-- Submit -->
    <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:ring-indigo-500">Save Changes</button>
</form>

<!-- AJAX PUT request -->
<script>
    document.getElementById('edit_تخزين_form').addEventListener('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(this);

        fetch('../backend/تخزين.php', {
            method: 'PUT',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_تخزين.php';
            } else {
                console.error('Error:', data.error);
            }
        })
        .catch(error => console.error('Error:', error));
    });
</script>


**backend/تخزين.php**

<?php
// Get id from URL
$id = $_GET['id'];

// Validate id
if (!$id) {
    header('Location: list_تخزين.php');
    exit;
}

// Connect to database
$mysqli = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($mysqli->connect_errno) {
    echo 'Error connecting to database: ' . $mysqli->connect_error;
    exit;
}

// Get existing record details
$query = "SELECT * FROM تخزين WHERE id = '$id'";
$result = $mysqli->query($query);

// Fetch data
$data = $result->fetch_assoc();

// Close connection
$mysqli->close();

// Output data
echo json_encode($data);
?>


**backend/تخزين.php (PUT request)**

<?php
// Get id from URL
$id = $_GET['id'];

// Validate id
if (!$id) {
    header('Location: list_تخزين.php');
    exit;
}

// Connect to database
$mysqli = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($mysqli->connect_errno) {
    echo 'Error connecting to database: ' . $mysqli->connect_error;
    exit;
}

// Get form data
$name = $_POST['name'];
$description = $_POST['description'];

// Update record
$query = "UPDATE تخزين SET name = '$name', description = '$description' WHERE id = '$id'";
$mysqli->query($query);

// Close connection
$mysqli->close();

// Output success message
echo json_encode(['success' => true]);
?>