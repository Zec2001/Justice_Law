<?php
// Process contact form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data
    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ""));
    $service = htmlspecialchars(trim($_POST["service"] ?? ""));
    $message = htmlspecialchars(trim($_POST["message"] ?? ""));
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required.";
    }
    
    // If no errors, process the form
    if (empty($errors)) {
        // Email configuration (update with your email)
        $to = "info@justicelaw.co.zm"; // Change to your email
        $subject = "New Contact Form Submission - " . ($service ? ucfirst($service) : "General Inquiry");
        
        $email_body = "New contact form submission:\n\n";
        $email_body .= "Name: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Phone: " . ($phone ? $phone : "Not provided") . "\n";
        $email_body .= "Service: " . ($service ? ucfirst(str_replace("-", " ", $service)) : "Not specified") . "\n\n";
        $email_body .= "Message:\n$message\n";
        
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        // Send email
        if (mail($to, $subject, $email_body, $headers)) {
            // Success - redirect with success message
            header("Location: contact.html?status=success");
            exit();
        } else {
            // Email failed
            header("Location: contact.html?status=error&message=" . urlencode("Failed to send message. Please try again later."));
            exit();
        }
    } else {
        // Validation errors
        $error_message = implode(" ", $errors);
        header("Location: contact.html?status=error&message=" . urlencode($error_message));
        exit();
    }
} else {
    // Not a POST request
    header("Location: contact.html");
    exit();
}
?>
