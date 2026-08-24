<?php
// add.php
require_once("includes/connect_to_mysql.php");
require_once("includes/functions.php"); // Load our versioned function

if (isset($_POST['submit'])) {
    // Define the columns for the menu_items table
    $columns = ['item_name', 'category', 'price'];
    
    // Grab the values from the HTML form
    $values = [$_POST['item_name'], $_POST['category'], $_POST['price']];

    // Call Version 2 of the function
    if (insertRecord($connection, 'menu_items', $columns, $values)) {
        header("Location: index.php");
        exit;
    }
}

include("includes/header.php");
?>

<div class="form-container add-form">
    <h2>Add New Jolly Meal</h2>
    <form method="POST" action="">
        <label>Item Name:</label>
        <input type="text" name="item_name" placeholder="e.g., 1-pc Chickenjoy w/ Rice" required>

        <label>Category:</label>
        <select name="category" required>
            <option value="Chickenjoy">Chickenjoy</option>
            <option value="Burgers">Burgers</option>
            <option value="Noodles">Noodles</option>
            <option value="Desserts">Desserts</option>
            <option value="Sides">Sides</option>
        </select>

        <label>Price (PHP):</label>
        <input type="number" step="0.01" name="price" placeholder="0.00" required>

        <button type="submit" name="submit" class="btn-submit">Save to Menu</button>
    </form>
    <a href="index.php" class="back-link">Cancel and Return</a>
</div>

<?php 

include("includes/footer.php"); 
?>