<?php

declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

require_post_method();

$name = post_value('name');
$email = post_value('email');
$phone = post_value('phone');
$message = post_value('message');

if ($name === '' || $email === '' || $message === '') {
    send_json(422, [
        'success' => false,
        'message' => 'Please fill in all required fields.'
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    send_json(422, [
        'success' => false,
        'message' => 'Please provide a valid email address.'
    ]);
}

$record = [
    'id' => bin2hex(random_bytes(8)),
    'type' => 'contact',
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
    'submittedAt' => date(DATE_ATOM),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
];

try {
    $pdo = db_connection();
    $statement = $pdo->prepare(
        'INSERT INTO contacts (request_id, name, email, phone, message, submitted_at, ip_address)
         VALUES (:request_id, :name, :email, :phone, :message, :submitted_at, :ip_address)'
    );

    $statement->execute([
        ':request_id' => $record['id'],
        ':name' => $record['name'],
        ':email' => $record['email'],
        ':phone' => $record['phone'],
        ':message' => $record['message'],
        ':submitted_at' => $record['submittedAt'],
        ':ip_address' => $record['ip'],
    ]);
} catch (Throwable $exception) {
    send_json(500, [
        'success' => false,
        'message' => 'Could not save your message. Please try again.'
    ]);
}

send_json(200, [
    'success' => true,
    'message' => "Thank you {$name}! Your message has been received."
]);
