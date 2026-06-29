<?php
// Start session for CSRF protection
session_start();

require_once 'model.php';

// Initialize variables
$errors = [];
$success = false;
$customers = null;

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors['csrf'] = 'Invalid CSRF token. Please try again.';
    } else {
        // Validate and sanitize inputs
        $name = trim($_POST['name'] ?? '');
        $surname = trim($_POST['surname'] ?? '');
        $age = trim($_POST['age'] ?? '');
        $phoneNumber = trim($_POST['phone_number'] ?? '');

        // Validate name
        if (empty($name)) {
            $errors['name'] = 'Name is required.';
        } elseif (!preg_match('/^[a-zA-Z\s\-\'\.]+$/', $name)) {
            $errors['name'] = 'Name contains invalid characters. Only letters, spaces, hyphens, apostrophes, and periods are allowed.';
        } elseif (strlen($name) > 100) {
            $errors['name'] = 'Name is too long (max 100 characters).';
        }

        // Validate surname
        if (empty($surname)) {
            $errors['surname'] = 'Surname is required.';
        } elseif (!preg_match('/^[a-zA-Z\s\-\'\.]+$/', $surname)) {
            $errors['surname'] = 'Surname contains invalid characters. Only letters, spaces, hyphens, apostrophes, and periods are allowed.';
        } elseif (strlen($surname) > 100) {
            $errors['surname'] = 'Surname is too long (max 100 characters).';
        }

        // Validate age
        if (empty($age)) {
            $errors['age'] = 'Age is required.';
        } elseif (!is_numeric($age)) {
            $errors['age'] = 'Age must be a number.';
        } elseif ($age < 0 || $age > 120) {
            $errors['age'] = 'Age must be between 0 and 120.';
        } elseif (!is_int((int)$age)) {
            $errors['age'] = 'Age must be a whole number.';
        }

        // Validate phone number
        if (empty($phoneNumber)) {
            $errors['phone_number'] = 'Phone number is required.';
        } elseif (!preg_match('/^[0-9\s\-\(\)\+]{9,20}$/', $phoneNumber)) {
            $errors['phone_number'] = 'Phone number must be 9-20 digits, may include spaces, hyphens, parentheses, and plus sign.';
        } elseif (strlen($phoneNumber) > 20) {
            $errors['phone_number'] = 'Phone number is too long (max 20 characters).';
        }

        // If no validation errors, insert into database
        if (empty($errors)) {
            // Sanitize data for database
            $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $surname = htmlspecialchars($surname, ENT_QUOTES, 'UTF-8');
            $age = (int)$age;
            $phoneNumber = htmlspecialchars($phoneNumber, ENT_QUOTES, 'UTF-8');

            if (insertCustomer($name, $surname, $age, $phoneNumber)) {
                $success = true;
                // Regenerate CSRF token after successful submission
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            } else {
                $errors['database'] = 'Failed to insert customer. Please try again.';
            }
        }
    }
    
    // If there are errors, we'll show the form again with errors
    // If successful, we'll redirect to prevent form resubmission
    if ($success) {
        header("Location: index.php?success=1");
        exit;
    }
}

// Get customers for display
$customers = getCustomers();

// Include views
require_once 'form.php';
require_once 'data_display.php';

// Close database connection
if ($customers) {
    $customers->free();
}
?>