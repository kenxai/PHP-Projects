<?php
 
require_once("includes/connect_to_mysql.php");

 
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM menu_items WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $item = mysqli_fetch_assoc($result);
}


if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($connection, $_POST['item_name']);
    $category = mysqli_real_escape_string($connection, $_POST['category']);
    $price = mysqli_real_escape_string($connection, $_POST['price']);

    $update_query = "UPDATE menu_items SET item_name='$name', category='$category', price='$price' WHERE id=$id";
    
    if (mysqli_query($connection, $update_query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($connection);
    }
}


include("includes/header.php");
?>

<div class="form-container edit-form">
    <h2>Update Jolly Meal</h2>
    <form method="POST" action="">
        <label>Item Name:</label>
        <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>

        <label>Category:</label>
        <select name="category" required>
            <option value="Chickenjoy" <?php if($item['category'] == 'Chickenjoy') echo 'selected'; ?>>Chickenjoy</option>
            <option value="Burgers" <?php if($item['category'] == 'Burgers') echo 'selected'; ?>>Burgers</option>
            <option value="Noodles" <?php if($item['category'] == 'Noodles') echo 'selected'; ?>>Noodles</option>
            <option value="Desserts" <?php if($item['category'] == 'Desserts') echo 'selected'; ?>>Desserts</option>
            <option value="Sides" <?php if($item['category'] == 'Sides') echo 'selected'; ?>>Sides</option>
        </select>

        <label>Price (PHP):</label>
        <input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>" required>

        <button type="submit" name="update" class="btn-update">Update Item</button>
    </form>
    <a href="index.php" class="back-link">Cancel and Return</a>
</div>

<?php 

include("includes/footer.php"); 
?>