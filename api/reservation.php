<?php

declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

require_post_method();

$name = post_value('name');
$phone = post_value('phone');
$person = post_value('person');
$reservationDate = post_value('reservation-date');
$time = post_value('time');
$message = post_value('message');

if ($name === '' || $phone === '' || $person === '' || $reservationDate === '' || $time === '') {
    send_json(422, [
        'success' => false,
        'message' => 'Please fill in all required fields.'
    ]);
}

$dateObject = DateTime::createFromFormat('Y-m-d', $reservationDate);
$validDate = $dateObject && $dateObject->format('Y-m-d') === $reservationDate;

if (!$validDate) {
    send_json(422, [
        'success' => false,
        'message' => 'Please provide a valid reservation date.'
    ]);
}

$guestCount = null;
if (preg_match('/^(\d+)-person$/', $person, $matches) === 1) {
    $guestCount = (int) $matches[1];
}

$record = [
    'id' => bin2hex(random_bytes(8)),
    'type' => 'reservation',
    'name' => $name,
    'phone' => $phone,
    'guests' => $person,
    'reservationDate' => $reservationDate,
    'reservationTime' => $time,
    'message' => $message,
    'submittedAt' => date(DATE_ATOM),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
];

try {
    $pdo = db_connection();
    $statement = $pdo->prepare(
        'INSERT INTO reservations (
            request_id,
            name,
            phone,
            guests_label,
            guests_count,
            reservation_date,
            reservation_time,
            message,
            submitted_at,
            ip_address
        ) VALUES (
            :request_id,
            :name,
            :phone,
            :guests_label,
            :guests_count,
            :reservation_date,
            :reservation_time,
            :message,
            :submitted_at,
            :ip_address
        )'
    );

    $statement->execute([
        ':request_id' => $record['id'],
        ':name' => $record['name'],
        ':phone' => $record['phone'],
        ':guests_label' => $record['guests'],
        ':guests_count' => $guestCount,
        ':reservation_date' => $record['reservationDate'],
        ':reservation_time' => $record['reservationTime'],
        ':message' => $record['message'],
        ':submitted_at' => $record['submittedAt'],
        ':ip_address' => $record['ip'],
    ]);
} catch (Throwable $exception) {
    send_json(500, [
        'success' => false,
        'message' => 'Could not save your booking request. Please try again.'
    ]);
}

send_json(200, [
    'success' => true,
    'message' => "Thank you {$name}! Your reservation request has been received."
]);
