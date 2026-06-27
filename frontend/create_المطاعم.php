**create_المطاعم.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Check for empty fields
    if (empty($name) || empty($address) || empty($phone) || empty($email)) {
        echo '<div class="alert alert-danger">Please fill in all fields.</div>';
    } else {
        // Insert data into database
        $sql = "INSERT INTO المطاعم (name, address, phone, email) VALUES (?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssss", $name, $address, $phone, $email);
        if ($stmt->execute()) {
            echo '<div class="alert alert-success">Restaurant added successfully.</div>';
            header('Location: list_المطاعم.php');
            exit;
        } else {
            echo '<div class="alert alert-danger">Error adding restaurant.</div>';
        }
    }
}

// Include header
require_once '../includes/header.php';

// Include premium Tailwind UI form
?>

<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-4">Add New Restaurant</h1>
    <form id="create-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4" method="POST">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Restaurant Name:</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Restaurant Name">
        </div>
        <div class="mb-4">
            <label for="address" class="block text-gray-700 text-sm font-bold mb-2">Address:</label>
            <input type="text" id="address" name="address" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Address">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">Phone:</label>
            <input type="text" id="phone" name="phone" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Phone">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
            <input type="email" id="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Email">
        </div>
        <button type="submit" name="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Add Restaurant</button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/المطاعم.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_المطاعم.php';
                    } else {
                        alert('Error adding restaurant.');
                    }
                }
            });
        });
    });
</script>

**Note:** This code assumes that you have a database connection established in `database.php` and a `mysqli` object named `$mysqli`. You should replace this with your actual database connection code.

Also, this code uses the `emerald-600` and `teal-500` colors from the Tailwind UI color palette. You can adjust these colors to match your desired design.

The JavaScript code uses the `$.ajax` method to send the form data to the `../backend/المطاعم.php` script. If the response is 'success', it redirects the user to the `list_المطاعم.php` page. If there is an error, it displays an alert message.