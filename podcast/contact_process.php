<?php
// Include database connection
include('NiceAdmin/conn.php');

// Set header to prevent page refresh and handle CORS
header('Content-Type: application/json');

if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message']))
{
    // Get and sanitize form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Check if contact table exists, create if not
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'contact'");
    if (mysqli_num_rows($table_check) == 0) {
        $create_table = "CREATE TABLE contact (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        if (!mysqli_query($conn, $create_table)) {
            echo json_encode([
                'success' => false,
                'message' => 'Error creating contact table: ' . mysqli_error($conn)
            ]);
            exit;
        }
    }
    
    // Insert into database
    $query1 = "INSERT INTO contact(name, email, message) VALUES('$name', '$email', '$message')";
    $result1 = mysqli_query($conn, $query1);
    
    if($result1)
    {
        echo json_encode([
            'success' => true,
            'message' => 'Message sent successfully!'
        ]);
    } else {
        $error = mysqli_error($conn);
        echo json_encode([
            'success' => false,
            'message' => 'Database Error: ' . $error
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields'
    ]);
}
?>
