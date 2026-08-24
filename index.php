<?php
// index.php
require_once("includes/connect_to_mysql.php");
require_once("includes/functions.php");

// Dynamic Delete Logic
if (isset($_GET['delete']) && isset($_GET['table'])) {
    $id = $_GET['delete'];
    $table = $_GET['table']; // e.g., 'menu_items' or 'employees'
    
    deleteRecord($connection, $table, $id);
    header("Location: index.php");
    exit;
}

include("includes/header.php");
?>

<div class="container">
    <a href="add.php" class="btn btn-add">+ Add New Jolly Meal</a>
    <a href="add_employee.php" class="btn btn-add" style="background-color: #FFC72C; color: #E31837; margin-left: 10px;">+ Add New Staff</a>

    <?php
    // --- Render Menu Items ---
    $menu_query = "SELECT * FROM menu_items";
    $menu_result = mysqli_query($connection, $menu_query);
    $menu_headers = ['ID', 'Item Name', 'Category', 'Price (PHP)'];
    $menu_cols = ['id', 'item_name', 'category', 'price'];
    
    // Pass 'menu_items' as the 5th parameter for the action buttons
    renderRecords($menu_result, "🐝 Jollibee Menu Inventory", $menu_headers, $menu_cols, 'menu_items');

    echo "<hr style='border: 2px solid #FFC72C; margin-top: 40px;'>";

    // --- Render Employees ---
    $emp_query = "SELECT * FROM employees";
    $emp_result = mysqli_query($connection, $emp_query);
    $emp_headers = ['Staff ID', 'First Name', 'Last Name', 'Role', 'Assigned Shift'];
    $emp_cols = ['id', 'first_name', 'last_name', 'role', 'shift'];
    
    // Pass 'employees' as the 5th parameter for the action buttons
    renderRecords($emp_result, "🧑‍🍳 Jollibee Staff Directory", $emp_headers, $emp_cols, 'employees');
    ?>
</div>

<?php include("includes/footer.php"); ?>