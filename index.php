<?php
 
require_once("includes/connect_to_mysql.php");

 
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete_query = "DELETE FROM menu_items WHERE id=$id";
    mysqli_query($connection, $delete_query);
    header("Location: index.php");
    exit;
}

 
$query = "SELECT * FROM menu_items";
$result = mysqli_query($connection, $query);

 
include("includes/header.php");
?>

<div class="container">
    <a href="add.php" class="btn btn-add">+ Add New Jolly Meal</a>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Category</th>
            <th>Price (PHP)</th>
            <th>Actions</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><strong><?php echo htmlspecialchars($row['item_name']); ?></strong></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td>₱<?php echo number_format($row['price'], 2); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="index.php?delete=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this Jolly item?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php 

include("includes/footer.php"); 
?>