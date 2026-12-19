<?php

namespace App\Templates;

use App\ReturnData;
use App\ReturnType;
use App\ReturnDirection;

class TemplateCancelBooking
{
    public function getCancelBookingPage() //https://greatapart/cancel-booking.php
    {

        $languageId = (int)($_GET['languageId'] ?? 1);
        ob_start();
?>
        <!DOCTYPE html>
        <html lang="uk">

        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
            <meta http-equiv="x-ua-compatible" content="ie=edge" />
            <meta name="robots" content="noindex, nofollow">
            <link rel="apple-touch-icon" sizes="180x180" href="/images/favicon/apple-touch-icon.png">
            <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon/favicon-32x32.png">
            <link rel="icon" type="image/png" sizes="16x16" href="/images/favicon/favicon-16x16.png">
            <link rel="manifest" href="/images/favicon/site.webmanifest">
            <link rel="mask-icon" href="/images/favicon/safari-pinned-tab.svg" color="#5bbad5">
            <link rel="shortcut icon" href="/images/favicon/favicon.ico">
            <title>cancel-booking</title>
            <meta name="msapplication-TileColor" content="#da532c">
            <meta name="theme-color" content="#ffffff">

        <body>
            HI
            HI
        </body>

        </html>
<?php
        $rawTemplate = ob_get_clean();
        $localization = new \App\Localization($languageId);
        $html = $localization->translate($rawTemplate);
        ReturnData::getInstance()->setHeader("Content-Type: text/html", "text/html");
        ReturnData::getInstance()->set($html, ReturnType::DATA, "", ReturnDirection::USER);
    }
}
