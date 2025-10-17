<?php

// Assume you have received the email input from a form (using POST method)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Check if the 'email' field exists and is not empty
    if (isset($_POST['email']) && !empty($_POST['email'])) {
        
        $email = $_POST['email'];

        // 2. Sanitize the email string
        // Removes all illegal characters from an email address
        $sanitized_email = filter_var($email, FILTER_SANITIZE_EMAIL);
        
        // 3. Validate the sanitized email format
        // Checks if the email format is valid (e.g., has a user part, an '@', and a domain part)
        if (filter_var($sanitized_email, FILTER_VALIDATE_EMAIL)) {
            
            // Validation SUCCESS!
            echo "✅ The email address '$sanitized_email' is **VALID**.";
            
            // You can now safely use the $sanitized_email variable (e.g., save it to the database)
            
        } else {
            // Validation FAILURE!
            echo "❌ The email address '$email' is **INVALID**.";
        }
        
    } else {
        echo "⚠️ Email field is required.";
    }
}

// Below is a simple example form for testing (optional)
?>

<form method="post" action="">
    <label for="email">Enter Email:</label>
    <input type="text" id="email" name="email" required>
    <button type="submit">Validate</button>
</form>