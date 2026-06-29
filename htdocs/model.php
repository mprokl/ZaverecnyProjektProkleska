<?php
function getDbConnection() {
    $db = new mysqli("localhost", "root", "", "insurance");
    if ($db->connect_error) {
        // Log error and provide user-friendly message
        error_log("Database connection failed: " . $db->connect_error);
        die("Database connection error. Please try again later.");
    }
    return $db;
}

// Get all customers with proper connection handling
function getCustomers() {
    $db = getDbConnection();
    $sql = "SELECT * FROM customers";
    $result = $db->query($sql);

    if ($result === false) {
        error_log("Database query error: " . $db->error);
        $db->close();
        die("Error: Cannot retrieve data from the database.");
    }

    // Don't close connection here - let the caller decide
    // when to close it based on usage
    return $result;
}

// Insert customer with prepared statement
function insertCustomer($name, $surname, $age, $phoneNumber) {
    $db = getDbConnection();
    
    $sql = "INSERT INTO customers (name, surname, age, phone_number) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    
    if ($stmt === false) {
        error_log("Prepare failed: " . $db->error);
        $db->close();
        die("Database error. Please try again later.");
    }
    
    $stmt->bind_param("ssss", $name, $surname, $age, $phoneNumber);
    $success = $stmt->execute();
    
    $stmt->close();
    $db->close();
    
    return $success;
}

// Close database result and connection
function closeDatabaseResources($result, $db = null) {
    if ($result) {
        $result->free();
    }
    if ($db) {
        $db->close();
    }
}
?>