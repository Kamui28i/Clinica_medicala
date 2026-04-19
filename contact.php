<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    // Server-side validation
    if (empty($name) || empty($email) || empty($message)) {
        die("Toate câmpurile sunt obligatorii");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Email invalid");
    }

    echo "Mesaj trimis cu succes! Vă vom contacta în curând.";
}
?>