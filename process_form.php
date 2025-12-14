<?php

ini_set('display_errors', 1);


header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = isset($_POST["name"]) ? htmlspecialchars(trim($_POST["name"])) : '';
    $email = isset($_POST["email"]) ? htmlspecialchars(trim($_POST["email"])) : '';
    $subject = isset($_POST["subject"]) ? htmlspecialchars(trim($_POST["subject"])) : '';
    $message = isset($_POST["message"]) ? htmlspecialchars(trim($_POST["message"])) : '';
    
    // Validate data
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required.";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required.";
    }
    
   
    if (empty($errors)) {
       
     
        $data = "Name: $name\nEmail: $email\nSubject: $subject\nMessage: $message\n\n";
        $file_path = __DIR__ . '/contact_submissions.txt';
        file_put_contents($file_path, $data, FILE_APPEND | LOCK_EX);

        // After the file_put_contents line, add:
     if (file_exists('contact_submissions.txt')) {
    error_log("File created/updated successfully");
        } else {
    error_log("ERROR: File not created!");
    }
        // Return success message
         echo json_encode([
            "success" => true,
            "message" => "Thank you for your message! I will get back to you soon."
        ]);
    } else {
        // Return errors
        echo json_encode([
            "success" => false,
            "errors" => $errors
        ]);
    }
} else {
    // Not a POST request
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "errors" => ["Method not allowed."]
    ]);
}
?>