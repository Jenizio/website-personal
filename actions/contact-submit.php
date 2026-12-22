<?php
/**
 * Contact Form Submission Handler
 * 
 * Secure processing endpoint for the portfolio contact form.
 * Features:
 * - CSRF Token Verification
 * - Honeypot Anti-Spam Detection
 * - Strict Field Sanitization & Validation
 * - Prepared Statements via PDO
 * - Graceful Fallback Storage if MySQL is offline
 * - Dual Mode: JSON API for AJAX + Flash Redirect for standard POST
 */

// Start session securely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set JSON header if AJAX request
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
    || (isset($_POST['is_ajax']) && $_POST['is_ajax'] === '1');

if ($isAjax) {
    header('Content-Type: application/json; charset=utf-8');
}

// Helper to respond and exit
function sendResponse(bool $success, string $message, array $errors = [], bool $isAjax = false) {
    if ($isAjax) {
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'errors'  => $errors
        ]);
        exit;
    } else {
        $_SESSION['contact_flash'] = [
            'success' => $success,
            'message' => $message,
            'errors'  => $errors
        ];
        header('Location: ../index.php#contact');
        exit;
    }
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    sendResponse(false, 'Invalid request method. Only POST is allowed.', [], $isAjax);
}

// 1. Honeypot anti-spam check
if (!empty($_POST['website_hp'])) {
    // Spambot filled the honeypot field
    sendResponse(false, 'Spam detection triggered. Your message was not sent.', [], $isAjax);
}

// 2. CSRF Token Verification
$submittedToken = $_POST['csrf_token'] ?? '';
$sessionToken   = $_SESSION['csrf_token'] ?? '';

if (empty($submittedToken) || empty($sessionToken) || !hash_equals($sessionToken, $submittedToken)) {
    http_response_code(403);
    sendResponse(false, 'Security validation failed (Invalid CSRF token). Please refresh the page and try again.', [], $isAjax);
}

// 3. Extract and sanitize input data
$fullName = trim($_POST['full_name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$subject  = trim($_POST['subject'] ?? '');
$message  = trim($_POST['message'] ?? '');

$errors = [];

// Validate Full Name
if (empty($fullName)) {
    $errors['full_name'] = 'Full name is required.';
} elseif (mb_strlen($fullName) < 2) {
    $errors['full_name'] = 'Name must be at least 2 characters.';
} elseif (mb_strlen($fullName) > 150) {
    $errors['full_name'] = 'Name cannot exceed 150 characters.';
}

// Validate Email Address
if (empty($email)) {
    $errors['email'] = 'Email address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
} elseif (mb_strlen($email) > 191) {
    $errors['email'] = 'Email cannot exceed 191 characters.';
}

// Validate Subject
if (empty($subject)) {
    $errors['subject'] = 'Subject is required.';
} elseif (mb_strlen($subject) < 3) {
    $errors['subject'] = 'Subject must be at least 3 characters.';
} elseif (mb_strlen($subject) > 255) {
    $errors['subject'] = 'Subject cannot exceed 255 characters.';
}

// Validate Message
if (empty($message)) {
    $errors['message'] = 'Message content is required.';
} elseif (mb_strlen($message) < 10) {
    $errors['message'] = 'Message must be at least 10 characters long.';
} elseif (mb_strlen($message) > 5000) {
    $errors['message'] = 'Message cannot exceed 5000 characters.';
}

// If validation errors exist, abort early
if (!empty($errors)) {
    sendResponse(false, 'Please correct the highlighted errors and try again.', $errors, $isAjax);
}

// 4. Client Metadata
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
$userAgent = substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 255);

// 5. Connect to Database and Store Message
require_once __DIR__ . '/../config/database.php';

$pdo = getDbConnection();
$savedToDb = false;

if ($pdo !== null) {
    try {
        $sql = "INSERT INTO `contact_messages` 
                (`full_name`, `email`, `subject`, `message`, `ip_address`, `user_agent`, `created_at`) 
                VALUES (:full_name, :email, :subject, :message, :ip_address, :user_agent, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $savedToDb = $stmt->execute([
            ':full_name'  => htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'),
            ':email'      => filter_var($email, FILTER_SANITIZE_EMAIL),
            ':subject'    => htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'),
            ':message'    => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
            ':ip_address' => $ipAddress,
            ':user_agent' => $userAgent
        ]);
    } catch (PDOException $e) {
        error_log("Contact submission DB insert failure: " . $e->getMessage());
        $savedToDb = false;
    }
}

// 6. Graceful Fallback if DB is temporarily offline or table uninitialized
if (!$savedToDb) {
    // Save to backup JSON archive so no inquiry is ever lost
    $backupDir = __DIR__ . '/../database/messages_backup';
    if (!is_dir($backupDir)) {
        @mkdir($backupDir, 0755, true);
    }
    
    $backupFile = $backupDir . '/messages_' . date('Y-m') . '.json';
    $existing = [];
    if (file_exists($backupFile)) {
        $json = @file_get_contents($backupFile);
        $existing = json_decode($json, true) ?: [];
    }
    
    $existing[] = [
        'full_name'  => $fullName,
        'email'      => $email,
        'subject'    => $subject,
        'message'    => $message,
        'ip_address' => $ipAddress,
        'user_agent' => $userAgent,
        'created_at' => date('Y-m-d H:i:s'),
        'fallback'   => true
    ];
    
    @file_put_contents($backupFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Rotate CSRF token for subsequent requests
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$successMsg = 'Thank you! Your message has been sent successfully. I will get back to you shortly.';
sendResponse(true, $successMsg, [], $isAjax);
