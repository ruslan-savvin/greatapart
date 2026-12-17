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
    <link rel="stylesheet" href="/css/admin/base.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/page.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/calendar.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/table.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/icon.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/navbar.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/select.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/input.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/login.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/fontstyles.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/button.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/modal.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/indicatorCircular.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/indicatorLine.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/card.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/img.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/checkbox.css" type="text/css">
    <link rel="stylesheet" href="/css/admin/inputFile.css" type="text/css">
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
            <div id="buttonNav1" data-translate="global.nav.action" class="nav-div-hidden"></div>
            <div id="buttonNav2" data-translate="global.nav.chooseApartments" class="nav-div-hidden"></div>
            <div id="buttonNav3" class="nav-div-hidden">
                <div id="buttonNav31"></div> &triangledown;
            </div>
            <div id="adminOutput" data-translate="global.nav.out" class="nav-div-hidden"></div>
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
    <div id="pageCalendar" class="page page-left page-hidden">
        <div id="apartmentName1" class="page-header"></div>
        <button id="setData" data-translate="forma.calendar.button.setData" class="standard-btn"></button>
        <div class="container-calendar"></div>
    </div>
    <div id="page0" class="page page-right page-hidden ">
        <div id="apartmentName2" class="page-header"></div>
        <div id="tableAttachmentPointbookings"></div>
    </div>
    <div id="page1" class="page page-right page-hidden ">
        <div id="apartmentName3" class="page-header"></div>
        <div id="tableAttachmentPointdiscounts"></div>
        <button id="buttonSaveSettings" data-translate="forma.global.button.save" class="standard-btn"></button>
        <div id="page1-fields" class="page-fields"></div>
    </div>
    <div id="page3" class="page page-right page-hidden">
        <div id="apartmentName5" class="page-header"></div>
        <button id="buttonChannelManagerOptionSet" data-translate="forma.global.button.save" class="standard-btn"></button>
        <div id="page3-fields" class="page-fields"></div>
        <div data-translate="forma.channel.inscription.tableName" class="page-header"></div>
        <div id="tableAttachmentPointchannelPrice"></div>
    </div>
    <div id="page4" class="page page-right page-hidden">
        <div id="tableAttachmentPointimageResizes"></div>
        <label class='input-file'>
            <input id='selectFile2' type='file' name='file[]' multiple hidden></input>
        </label>
        <div id="tableAttachmentPointimages"></div>
    </div>
    <div id="page5" class="page page-right page-hidden">
        <div data-translate="forma.systemSettings.inscription.settings" class="page-header"></div>
        <button id="buttonSaveGeneralSettings" data-translate="forma.global.button.save" class="standard-btn"></button>
        <div id="page5-fields" class="page-fields"></div>
    </div>
    <div id="page6" class="page page-right page-hidden">
        <div data-translate="forma.reference.inscription.currencies" class="page-header"></div>
        <div id="tableAttachmentPointcurrencies"></div>
        <div data-translate="forma.reference.inscription.languages" class="page-header"></div>
        <div id="tableAttachmentPointlanguages"></div>
        <div data-translate="forma.reference.inscription.apartments" class="page-header"></div>
        <div id="tableAttachmentPointapartments"></div>
        <div data-translate="forma.reference.inscription.users" class="page-header"></div>
        <div id="tableAttachmentPointusers"></div>
        <div data-translate="forma.reference.inscription.tasks" class="page-header"></div>
        <div id="tableAttachmentPointtasks"></div>
    </div>
    <div id="page9" class="page page-right page-hidden ">
        <div class="button-row-space-between">
            <button id="scheduled" data-translate="Scheduled" class="standard-btn"></button>
        </div>
        <div id="tableAttachmentPointlog"></div>
    </div>
    <div id="page10" class="page page-right page-hidden ">
        <div id="apartmentName4" class="page-header"></div>
        <div id="tableAttachmentPointlocalization"></div>
    </div>
    <div id="page11" class="login-container page-hidden">
        <form id="blocklogin1" class="login-block login-block-hidden">
            <fieldset id="fieldBlocklogin1" class="fieldset fieldset-shadow">
                <legend id="legendEmail" data-translate="forma.authorization.inscription.login" class="legend"></legend>
                <input id="email" type="text" class="input-fieldset" autocomplete="on">
            </fieldset>
            <button id="buttonGetPas" type="submit" data-translate="forma.authorization.button.login" class="standard-btn"></button>
        </form>
        <form id="blocklogin2" class="login-block login-block-hidden">
            <fieldset class="fieldset fieldset-shadow">
                <legend id="fegrvt" data-translate="forma.authorization.inscription.dynamicPassword" class="legend"></legend>
                <input id="code" type="text" class="input-fieldset" autocomplete="on">
            </fieldset>
            <button id="buttonSetAuthorization" type="submit" data-translate="forma.authorization.button.authorize" class="standard-btn"></button>
            <button id="buttonPasswordReceived" data-translate="forma.authorization.button.didNotReceivePassword" class="standard-btn"></button>
        </form>
    </div>
    <script type="module" src="/js/admin/Main.js" id="main"></script>
</body>

</html>