<?php
include '../connection/dbconnection.php';


if (isset($_POST['username'])) {
    
    $username = mysqli_real_escape_string($conn, $_POST['username']);


    $query = "SELECT id FROM user WHERE username = ?";
    
    
    if ($stmt = $conn->prepare($query)) {
        
        $stmt->bind_param("s", $username);
        
    
        if ($stmt->execute()) {
            
            $stmt->store_result();

            
            if ($stmt->num_rows > 0) {
                echo "taken"; // Username is already taken
            } else {
                echo "available"; // Username is available
            }
        } else {
            
            echo "SQL execution error: " . $stmt->error; // Log SQL execution error
        }

        // Close the statement
        $stmt->close();
    } else {
        // Handle SQL preparation error
        echo "SQL preparation error: " . $conn->error; // Log preparation error
    }

    // Close the database connection
    $conn->close();
} else {
    echo "no_username"; // Handle case where username is not set
}
?>