<?php

require_once("includes/connect_to_mysql.php");

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($connection, $_POST['item_name']);
    $category = mysqli_real_escape_string($connection, $_POST['category']);
    $price = mysqli_real_escape_string($connection, $_POST['price']);

    $insert_query = "INSERT INTO menu_items (item_name, category, price) VALUES ('$name', '$category', '$price')";
    
    if (mysqli_query($connection, $insert_query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($connection);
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