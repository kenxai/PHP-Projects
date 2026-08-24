<?php

require_once("includes/connect_to_mysql.php");
require_once("includes/functions.php");

if (isset($_POST['submit_emp'])) {
    // 1. Define the exact column names from your database
    $columns = ['first_name', 'last_name', 'role', 'shift'];
    
    // 2. Grab the corresponding values from the form below
    $values = [$_POST['first_name'], $_POST['last_name'], $_POST['role'], $_POST['shift']];

    // 3. Call the reusable function
    if (insertRecord($connection, 'employees', $columns, $values)) {
        // Redirect back to the dashboard upon success
        header("Location: index.php");
        exit;
    }
}

// Include the standard header
include("includes/header.php");
?>

<div class="form-container" style="border-top: 8px solid #FFC72C;">
    <h2 style="color: #E31837;">Add Jollibee Staff</h2>
    <form method="POST" action="">
        <label>First Name:</label>
        <input type="text" name="first_name" placeholder="e.g., Juan" required>

        <label>Last Name:</label>
        <input type="text" name="last_name" placeholder="e.g., Dela Cruz" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="Store Manager">Store Manager</option>
            <option value="Cashier">Cashier</option>
            <option value="Cook">Cook</option>
            <option value="Delivery Rider">Delivery Rider</option>
        </select>

        <label>Assigned Shift:</label>
        <select name="shift" required>
            <option value="Morning">Morning (6AM - 2PM)</option>
            <option value="Mid">Mid (2PM - 10PM)</option>
            <option value="Night">Night (10PM - 6AM)</option>
        </select>

        <button type="submit" name="submit_emp" class="btn-submit" style="background-color: #FFC72C; color: #E31837;">Save Employee</button>
    </form>
    <a href="index.php" class="back-link">Cancel and Return</a>
</div>

<?php 
// Include the standard footer
include("includes/footer.php"); 
?>