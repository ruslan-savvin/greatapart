<?php

namespace App\Templates;

use App\ReturnData;
use App\ReturnType;
use App\ReturnDirection;
use App\Localization;

class TemplateOnlineCheckin
{
    public function getOnlineCheckinPage() //https://greatapart/online-checkin.php?id=a7f93c1b04&languageId=3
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
            <title>Online Check-in</title>
            <meta name="msapplication-TileColor" content="#da532c">
            <meta name="theme-color" content="#ffffff">
            <link rel="stylesheet" href="/css/admin/constants.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/fontstyles.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/base.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/login.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/input.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/button.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/indicatorCircular.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/modal.css" type="text/css">
            <style>
                .checkin-card-bg {
                    background-color: #ffffff;
                    border-radius: var(--page-radius);
                    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
                    padding: calc(var(--main-gap) * 2) !important;
                }

                .checkin-preview {
                    display: none;
                    max-width: 100%;
                    max-height: 140px;
                    margin-top: 8px;
                    border-radius: 0.25rem;
                    border: 1px solid #777;
                    object-fit: contain;
                }
            </style>
        </head>

        <body>
            <div id="dropdown" class="dropdown"></div>
            <div id='indicatorBook' class='indicator-book-none'>
                <div id='circularG_1' class='circularG'></div>
                <div id='circularG_2' class='circularG'></div>
                <div id='circularG_3' class='circularG'></div>
                <div id='circularG_4' class='circularG'></div>
                <div id='circularG_5' class='circularG'></div>
                <div id='circularG_6' class='circularG'></div>
                <div id='circularG_7' class='circularG'></div>
                <div id='circularG_8' class='circularG'></div>
            </div>

            <div class="login-container">
                <div class="login-block checkin-card-bg" id="checkinContainer">
                    <div class="page-header" style="text-align: center;" data-translate="forma.onlineCheckin.inscription.title"></div>

                    <fieldset class="fieldset fieldset-shadow">
                        <legend class="legend" data-translate="forma.bookingSettings.inscription.nameGest"></legend>
                        <input id="firstName" class="input-fieldset" type="text">
                    </fieldset>

                    <fieldset class="fieldset fieldset-shadow">
                        <legend class="legend" data-translate="forma.bookingSettings.inscription.surnameGest"></legend>
                        <input id="surname" class="input-fieldset" type="text">
                    </fieldset>

                    <input type="file" id="passportFile" name="passportFile" accept="image/*" style="display: none;">
                    <button type="button" id="uploadPassportBtn" class="standard-btn" data-translate="forma.onlineCheckin.button.uploadPassport"></button>
                    <div id="fileNameDisplay" style="font-size: var(--font-size-mini); text-align: center;"></div>
                    <img id="imagePreview" class="checkin-preview" alt="Preview">
                    <button type="button" id="submitCheckinBtn" class="standard-btn" data-translate="forma.onlineCheckin.button.confirm"></button>
                </div>
            </div>

            <script type="module" src="/js/booking/OnlineCheckinPage.js" id="main"></script>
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
