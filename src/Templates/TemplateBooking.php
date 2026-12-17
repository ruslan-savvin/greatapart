<?php

namespace App\Templates;

use App\ReturnData;
use App\ReturnType;
use App\ReturnDirection;

class TemplateBooking
{
    public function getTemplateBookingPage()
    {


        ob_start();
?>
        <!DOCTYPE html>
        <html>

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
            <title data-translate='["templates.booking.mainTitle"]'>Apartment Booking</title>
            <meta name="msapplication-TileColor" content="#da532c">
            <meta name="theme-color" content="#ffffff">
            <link rel="stylesheet" href="/css/admin/constants.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/page.css" type="text/css">
            <link rel="stylesheet" href="/css/booking/booking.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/navbar.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/select.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/indicatorCircular.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/icon.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/base.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/button.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/calendar.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/modal.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/input.css" type="text/css">
            <link rel="stylesheet" href="/css/admin/fontstyles.css" type="text/css">
        </head>

        <body>
            <div id="dropdown" class="dropdown"></div>
            <div class="container-nav">
                <img class="logo" src="/images/favicon/logo.png" alt="logo">
                <input type="checkbox" name="menu" id="menuburger" data-menuburger>
                <label for="menuburger" class="menu-burger nav-div-hidden" data-menuburger>
                    <span data-menuburger></span>
                    <span data-menuburger></span>
                    <span data-menuburger></span>
                </label>
                <nav>
                    <div id="buttonNav2" class="nav-div-hidden">
                        <div id="buttonNav20"></div>
                        <div id="buttonNav21"></div> &triangledown;
                    </div>
                    <div id="buttonNav3" class="nav-div-hidden">
                        <div id="buttonNav31"></div> &triangledown;
                    </div>
                </nav>
            </div>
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
            <div id="pageCalendar" class="page page-left-booking page-hidden">
                <button id="backToBookingBtn" data-translate="forma.booking.button.inscription.backToBooking" class="standard-btn btn-hidden"></button>
                <div id="apartmentTitle2" style="font-size: 20px; color: #2563eb; font-weight: 600; line-height: 1.2;"></div>
                <fieldset id="fieldsetTitleDateArrival2" class="fieldset fieldset-shadow">
                    <legend class="legend" data-translate="forma.bookingSettings.inscription.periodstay"></legend>
                    <input id="titleDateArrival2" class="input-fieldset" type="text" disabled>
                </fieldset>
                <div class="container-calendar"></div>
            </div>
            <div id="page0" class="page page-right-booking page-hidden ">
                <button id="backToCalendarBtn" data-translate="forma.booking.button.inscription.backToCalendar" class="standard-btn btn-hidden"></button>
                <div id="apartmentTitle1" style="font-size: 20px; color: #2563eb; font-weight: 600; line-height: 1.2;"></div>
                <fieldset class="fieldset fieldset-shadow">
                    <legend class="legend" data-translate="forma.bookingSettings.inscription.periodstay"></legend>
                    <input id="titleDateArrival" class="input-fieldset" type="text" disabled>
                </fieldset>
                <div class="booking-input-zone">
                    <fieldset class="fieldset fieldset-shadow">
                        <legend class="legend" data-translate="forma.authorization.inscription.wishes"></legend>
                        <input id="wishes" class="input-fieldset">
                    </fieldset>
                    <div class="table-btn-half-row">
                        <button id="_1" data-translate="table.bookings.editor.countAdultGuest" class="table-btn"></button>
                        <button id="_2" data-translate="table.bookings.editor.countChildren" class="table-btn"></button>
                    </div>
                    <div class="table-btn-half-row">
                        <button id="_3" data-translate="table.bookings.editor.countAdditionalBedLinenChange" class="table-btn"></button>
                        <button id="_4" data-translate="table.bookings.editor.countAdditionalCleaning" class="table-btn"></button>
                    </div>
                    <fieldset class="fieldset fieldset-shadow">
                        <legend class="legend" data-translate="forma.bookingSettings.inscription.nameGest"></legend>
                        <input id="firstName" class="input-fieldset" type="text">
                    </fieldset>
                    <fieldset class="fieldset fieldset-shadow">
                        <legend class="legend" data-translate="forma.bookingSettings.inscription.surnameGest"></legend>
                        <input id="surname" class="input-fieldset" type="text">
                    </fieldset>
                </div>
                <div class="booking-auth-zone">
                    <fieldset class="fieldset fieldset-shadow">
                        <legend class="legend" data-translate="Email"></legend>
                        <input id="guestEmail" class="input-fieldset" type="email" autocomplete="email">
                    </fieldset>
                    <div style="display: flex; justify-content: center; gap: 14px;">
                        <a href="https://t.me/Great_Apart_bot?start=code" target="_blank" rel="noopener noreferrer" aria-label="Telegram" title="Telegram" style="display: inline-block; width: 44px; height: 44px; line-height: 44px; border-radius: 50%; background-color: #229ed9; color: #ffffff; font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-align: center; text-decoration: none;">TG</a>
                        <a href="viber://pa?chatURI=greatapart&context=code" target="_blank" rel="noopener noreferrer" aria-label="Viber" title="Viber" style="display: inline-block; width: 44px; height: 44px; line-height: 44px; border-radius: 50%; background-color: #7360f2; color: #ffffff; font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-align: center; text-decoration: none;">VB</a>
                        <button type="button" id="requestPasswordBtn" aria-label="Email" title="Email" style="width: 44px; height: 44px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: #ea580c; color: #ffffff; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.35); border: 0; outline: none; padding: 0; margin: 0; cursor: pointer;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="m22 7-10 6L2 7"></path>
                            </svg>
                        </button>
                    </div>
                    <fieldset class="fieldset fieldset-shadow">
                        <legend class="legend" data-translate="forma.authorization.inscription.oneTimeCode"></legend>
                        <input id="oneTimeCode" class="input-fieldset">
                    </fieldset>
                </div>
                <div id="costCalculationContainer"></div>
                <button id="bookingBtn" data-translate="forma.booking.button.inscription.booking" class="standard-btn"></button>
            </div>
            <script type="module" src="/js/booking/Main.js" id="main"></script>
        </body>

        </html>
<?php
        $html = ob_get_clean();

        ReturnData::getInstance()->setHeader("Content-Type: text/html", "text/html");
        ReturnData::getInstance()->set($html, ReturnType::DATA, "", ReturnDirection::USER);
    }
}
