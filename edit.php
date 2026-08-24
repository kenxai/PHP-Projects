<?php

require_once("includes/connect_to_mysql.php");
require_once("includes/functions.php");

$id = $_GET['id'];
$table = $_GET['table']; 

$result = mysqli_query($connection, "SELECT * FROM $table WHERE id=$id");
$record = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    if ($table == 'menu_items') {
        $cols = ['item_name', 'category', 'price'];
        $vals = [$_POST['item_name'], $_POST['category'], $_POST['price']];
    } elseif ($table == 'employees') {
        $cols = ['first_name', 'last_name', 'role', 'shift'];
        $vals = [$_POST['first_name'], $_POST['last_name'], $_POST['role'], $_POST['shift']];
    }

    if (updateRecord($connection, $table, $id, $cols, $vals)) {
        header("Location: index.php");
        exit;
    }
}

include("includes/header.php");
?>

<div class="form-container edit-form">
    <h2>Update <?php echo ($table == 'menu_items') ? 'Jolly Meal' : 'Staff Record'; ?></h2>
    
    <form method="POST" action="">
        
        <?php if ($table == 'menu_items'): ?>
            <label>Item Name:</label>
            <input type="text" name="item_name" value="<?php echo htmlspecialchars($record['item_name']); ?>" required>

            <label>Category:</label>
            <select name="category" required>
                <option value="Chickenjoy" <?php if($record['category'] == 'Chickenjoy') echo 'selected'; ?>>Chickenjoy</option>
                <option value="Burgers" <?php if($record['category'] == 'Burgers') echo 'selected'; ?>>Burgers</option>
                <option value="Noodles" <?php if($record['category'] == 'Noodles') echo 'selected'; ?>>Noodles</option>
                <option value="Desserts" <?php if($record['category'] == 'Desserts') echo 'selected'; ?>>Desserts</option>
            </select>

            <label>Price (PHP):</label>
            <input type="number" step="0.01" name="price" value="<?php echo $record['price']; ?>" required>

        <?php elseif ($table == 'employees'): ?>
            <label>First Name:</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($record['first_name']); ?>" required>

            <label>Last Name:</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($record['last_name']); ?>" required>

            <label>Role:</label>
            <select name="role" required>
                <option value="Store Manager" <?php if($record['role'] == 'Store Manager') echo 'selected'; ?>>Store Manager</option>
                <option value="Cashier" <?php if($record['role'] == 'Cashier') echo 'selected'; ?>>Cashier</option>
                <option value="Cook" <?php if($record['role'] == 'Cook') echo 'selected'; ?>>Cook</option>
            </select>

            <label>Assigned Shift:</label>
            <select name="shift" required>
                <option value="Morning" <?php if($record['shift'] == 'Morning') echo 'selected'; ?>>Morning</option>
                <option value="Mid" <?php if($record['shift'] == 'Mid') echo 'selected'; ?>>Mid</option>
                <option value="Night" <?php if($record['shift'] == 'Night') echo 'selected'; ?>>Night</option>
            </select>
        <?php endif; ?>

        <button type="submit" name="update" class="btn-update">Update Record</button>
    </form>
    <a href="index.php" class="back-link">Cancel and Return</a>
</div>

<?php include("includes/footer.php"); ?>