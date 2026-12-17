<?php

session_start();

date_default_timezone_set('Asia/Kolkata');

/* Allow POST Requests Only */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: index.php');
    exit;

}

/* Identify Form Type */

$allowedKinds = [
    'enquiry',
    'contact',
    'site_visit'
];

$kind = $_POST['kind'] ?? '';

if (!is_string($kind) ||
    !in_array($kind, $allowedKinds, true)) {

    header('Location: index.php', true, 303);
    exit;

}

/* Redirect With Status Message */

function finish($status, $message)
{
    global $kind;

    $_SESSION['flash'][$kind] = [
        $status,
        $message
    ];

    $section = $kind === 'enquiry'
        ? 'enquiry'
        : 'contact';

    header(
        'Location: index.php#' . $section,
        true,
        303
    );

    exit;
}

/* CSRF Validation */

if (
    !is_string($_POST['csrf'] ?? null) ||
    !isset($_SESSION['csrf']) ||
    !hash_equals($_SESSION['csrf'], $_POST['csrf'])
) {

    finish(
        'error',
        'Invalid request. Please try again.'
    );

}

/* Required Field Validation */

foreach (['name', 'phone', 'email'] as $field) {

    if (!is_string($_POST[$field] ?? null)) {

        finish(
            'error',
            'Please complete all required fields.'
        );

    }

}

/* Sanitize Input */

$name = trim($_POST['name']);

$phone = preg_replace(
    '/[\s()-]/',
    '',
    trim($_POST['phone'])
);

$email = trim($_POST['email']);

/* Name Validation */

if (strlen($name) < 2 || strlen($name) > 100) {

    finish(
        'error',
        'Please enter a valid name.'
    );

}

/* Phone Validation */

if (!preg_match('/^\+?[0-9]{10,15}$/D', $phone)) {

    finish(
        'error',
        'Please enter a valid phone number.'
    );

}

/* Email Validation */

if (
    strlen($email) > 254 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    finish(
        'error',
        'Please enter a valid email address.'
    );

}

/* =========================================
   CONTACT ENQUIRY VALIDATION
========================================= */

if ($kind === 'contact') {

    $message = $_POST['message'] ?? null;

    if (
        !is_string($message) ||
        strlen(trim($message)) < 2 ||
        strlen($message) > 2000
    ) {

        finish(
            'error',
            'Please enter a message of 2–2000 characters.'
        );

    }

    finish(
        'success',
        'Your enquiry details passed validation.
         Demo only: no enquiry was sent or stored.'
    );

}

/* =========================================
   SITE VISIT VALIDATION
========================================= */

if ($kind === 'site_visit') {

    $visitDate = $_POST['visit_date'] ?? null;

    $visitTime = $_POST['visit_time'] ?? null;

    /* Validate Required Fields */

    if (
        !is_string($visitDate) ||
        !is_string($visitTime)
    ) {

        finish(
            'error',
            'Please select your preferred visit date and time.'
        );

    }

    /* Validate Date Format */

    $date = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $visitDate
    );

    $today = new DateTimeImmutable('today');

    if (
        !$date ||
        $date->format('Y-m-d') !== $visitDate ||
        $date < $today
    ) {

        finish(
            'error',
            'Please select today or a future date.'
        );

    }

    /* Validate Time Slot */

    $allowedTimes = [
        'morning' => '9 AM - 12 PM',
        'afternoon' => '12 PM - 3 PM',
        'evening' => '3 PM - 6 PM'
    ];

    if (!array_key_exists($visitTime, $allowedTimes)) {

        finish(
            'error',
            'Please select a valid visit time.'
        );

    }

    /* Reject Time Slots Already Ended Today */

    $slotEndTimes = [
        'morning' => '12:00',
        'afternoon' => '15:00',
        'evening' => '18:00'
    ];

    $slotEnd = new DateTimeImmutable(
        $visitDate . ' ' . $slotEndTimes[$visitTime]
    );

    if ($slotEnd <= new DateTimeImmutable('now')) {

        finish(
            'error',
            'This time slot has already ended.
             Please choose another slot.'
        );

    }

    /* Demo Success Message */

    finish(
        'success',
        'Your preferred visit date and time passed validation.
         Demo only: no visit was booked or stored.'
    );

}

/* =========================================
   GET COST SHEET VALIDATION
========================================= */

finish(
    'success',
    'Your details passed validation.
     Demo only: no enquiry was sent or stored.'
);