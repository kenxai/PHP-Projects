<?php
// includes/functions.php

/* 
=========================================================
VERSION 1: Basic Insert Function
- Only capable of inserting exactly 3 fields.
=========================================================
function insertRecord($connection, $table_name, $val1, $val2, $val3) {
    $query = "INSERT INTO $table_name (item_name, category, price) 
              VALUES ('$val1', '$val2', '$val3')";
    
    return mysqli_query($connection, $query);
}
*/





// VERSION 2: Advanced Reusable Insert Function
function insertRecord($connection, $table_name, $columns_array, $values_array) {
    $columns_string = implode(", ", $columns_array);
    $escaped_values = [];
    foreach ($values_array as $value) {
        $escaped_values[] = "'" . mysqli_real_escape_string($connection, $value) . "'";
    }
    $values_string = implode(", ", $escaped_values);
    $query = "INSERT INTO $table_name ($columns_string) VALUES ($values_string)";
    return mysqli_query($connection, $query);
}




// Reusable Update Function
function updateRecord($connection, $table_name, $id, $columns_array, $values_array) {
    $updates = [];
    for ($i = 0; $i < count($columns_array); $i++) {
        $clean_val = mysqli_real_escape_string($connection, $values_array[$i]);
        $updates[] = $columns_array[$i] . " = '" . $clean_val . "'";
    }
    $update_string = implode(", ", $updates);
    $query = "UPDATE $table_name SET $update_string WHERE id=$id";
    return mysqli_query($connection, $query);
}





// Reusable Delete Function
function deleteRecord($connection, $table_name, $id) {
    $query = "DELETE FROM $table_name WHERE id=$id";
    return mysqli_query($connection, $query);
}





// Flexible Display Function with Dynamic Actions
function renderRecords($result_set, $title, $headers_array, $columns_array, $table_name) {
    echo "<div style='margin-top: 40px;'>";
    echo "<h2 style='color: #E31837;'>" . htmlspecialchars($title) . "</h2>";
    
    if (mysqli_num_rows($result_set) > 0) {
        echo "<table>";
        
        echo "<tr>";
        foreach ($headers_array as $header) {
            echo "<th>" . htmlspecialchars($header) . "</th>";
        }
        echo "<th>Actions</th>";
        echo "</tr>";
        
        while ($row = mysqli_fetch_assoc($result_set)) {
            echo "<tr>";
            foreach ($columns_array as $column_key) {
                $display_data = $row[$column_key];
                if ($column_key == 'price') { $display_data = '₱' . number_format($display_data, 2); }
                echo "<td>" . htmlspecialchars($display_data) . "</td>";
            }
            
            echo "<td>";
            echo "<a href='edit.php?id=" . $row['id'] . "&table=" . $table_name . "' class='btn btn-edit'>Edit</a> ";
            echo "<a href='index.php?delete=" . $row['id'] . "&table=" . $table_name . "' class='btn btn-delete' onclick=\"return confirm('Delete this record?');\">Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='padding: 20px; background: white; text-align: center;'>No records found.</p>";
    }
    echo "</div>";
}
?>