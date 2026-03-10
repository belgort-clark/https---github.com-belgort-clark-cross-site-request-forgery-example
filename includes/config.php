<?php

/**
 * config.php
 * Configuration and session management for CSRF protection
 * Handles CSRF token generation and form processing
 */

// Start the session to store the CSRF token
session_start();

// Create a CSRF token if one does not exist
if (empty($_SESSION['csrf_token'])) {
    // bin2hex converts binary data to hexadecimal representation, making it safe for storage and transmission
    // random_bytes generates cryptographically secure random bytes, which are ideal for creating unique tokens
    // you can adjust the length of the token by changing the number of bytes (32 bytes = 64 hex characters)
    // you could also use other methods to generate tokens, but this is a secure and widely used approach
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Initialize message variable
$message = [];
$errors = [];

// Initialize form field variables for sticky forms
$name = "";
$email = "";
$phone = "";
$subject = "";
$userMessage = "";
$newsletter = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if CSRF token is present in the POST data and session
    if (!isset($_POST['csrf_token'], $_SESSION['csrf_token'])) {
        // yes the die statement is a bit harsh, but it effectively stops the script if the token is missing, which is a critical security issue. 
        // In a production application, you might want to handle this more gracefully by showing an error message to the user instead of just terminating the script.    
        // Yes Karli, I understand that using die() can be harsh, but in this context, it's a straightforward way to immediately stop the script if the CSRF token is missing, which is a critical security issue. In a production application, you might want to handle this more gracefully by showing an error message to the user instead of just terminating the script. However, for this example, it effectively prevents any further processing if the token is not present, which is essential for security.
        die("CSRF token missing.");
    }

    // Use hash_equals to prevent timing attacks when comparing tokens
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token.");
    }

    // If token is valid, get the form data and sanitize
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
    $subject = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : '';
    $userMessage = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
    $newsletter = isset($_POST['newsletter']) ? htmlspecialchars($_POST['newsletter']) : '';

    // Validate all required fields
    if (empty($name)) {
        $errors[] = "Full Name";
    }
    if (empty($email)) {
        $errors[] = "Email Address";
    }
    if (empty($phone)) {
        $errors[] = "Phone Number";
    }
    if (empty($subject)) {
        $errors[] = "Subject";
    }
    if (empty($userMessage)) {
        $errors[] = "Message";
    }

    // If no errors, process the form successfully
    if (empty($errors)) {
        // In a real application, you would typically save the data to a database or perform other actions here
        $newsletterStatus = ($newsletter === 'yes') ? 'Yes' : ($newsletter === 'no' ? 'No' : 'Not selected');

        // Create detailed success message array with all submitted data
        // ucfirst() capitalizes the first character of the subject string (e.g., "general" becomes "General")
        $message = [
            "Full Name: " . $name,
            "Email: " . $email,
            "Phone: " . $phone,
            "Subject: " . ucfirst($subject),
            "Message: " . $userMessage,
            "Newsletter Subscription: " . $newsletterStatus
        ];

        // Clear form fields after successful submission
        $name = "";
        $email = "";
        $phone = "";
        $subject = "";
        $userMessage = "";
        $newsletter = "";

        // Optional: regenerate token after use
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}
