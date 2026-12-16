<?php
$phone = preg_replace('/[^0-9]/', '', $_GET['phone'] ?? '');

if ($phone) {
    header("Location: viber://chat?number=%2B" . $phone);
    exit;
}
