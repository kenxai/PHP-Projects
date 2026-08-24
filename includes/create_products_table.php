<?php

require_once("connect_to_mysql.php");

$query = "CREATE TABLE IF NOT EXISTS menu_items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL
)";

if (mysqli_query($connection, $query)) {
    echo "Table 'menu_items' created successfully.<br>";
} else {
    echo "Error creating table: " . mysqli_error($connection) . "<br>";
}

mysqli_close($connection);
?>