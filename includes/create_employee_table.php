<?php

require_once("connect_to_mysql.php");

$query = "CREATE TABLE IF NOT EXISTS employees (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role VARCHAR(50) NOT NULL,
    shift VARCHAR(20) NOT NULL
)";

if (mysqli_query($connection, $query)) {
    echo "Table 'employees' created successfully.<br>";
} else {
    echo "Error creating table: " . mysqli_error($connection) . "<br>";
}
mysqli_close($connection);
?>