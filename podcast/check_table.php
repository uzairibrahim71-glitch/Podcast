<?php
include "NiceAdmin/conn.php";

echo "<h3>Table Structure: infopodcast</h3>";
$result = mysqli_query($conn, "DESCRIBE infopodcast");

if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Check if table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'infopodcast'");
if (mysqli_num_rows($table_check) == 0) {
    echo "<h3>Table 'infopodcast' does not exist. Creating table...</h3>";
    $create_table = "CREATE TABLE infopodcast (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        country VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        socials TEXT,
        expertise VARCHAR(100) NOT NULL,
        career TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (mysqli_query($conn, $create_table)) {
        echo "Table created successfully!";
    } else {
        echo "Error creating table: " . mysqli_error($conn);
    }
}
?>
