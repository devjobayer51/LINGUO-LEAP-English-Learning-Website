<?php
// Optional PHP contact handler for PHP hosting (not GitHub Pages).
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}
$name = trim(strip_tags($_POST['name'] ?? ''));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = trim(strip_tags($_POST['phone'] ?? ''));
$course = trim(strip_tags($_POST['course'] ?? ''));
$message = trim(strip_tags($_POST['message'] ?? ''));
if ($name === '' || !$email || $message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please provide your name, a valid email and a message.']);
    exit;
}
$to = 'mdmojahidulislamnafiz01@gmail.com';
$subject = 'New LINGUO LEAP website enquiry';
$body = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nInterested in: {$course}\n\nMessage:\n{$message}";
$headers = "From: LINGUO LEAP Website <no-reply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ">\r\n";
$headers .= "Reply-To: {$email}\r\n";
if (mail($to, $subject, $body, $headers)) {
    echo json_encode(['ok' => true, 'message' => 'Thank you. Your message has been sent.']);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Email could not be sent. Please contact us through WhatsApp.']);
}
