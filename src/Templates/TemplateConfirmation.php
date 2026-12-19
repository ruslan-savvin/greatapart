<?php

namespace App\Templates;

use App\DataProvider;

class TemplateConfirmation
{

    private static function extractCostVars(array $snapshot): array
    {
        $general          = $snapshot['general'] ?? [];
        $cost             = $snapshot['cost'] ?? [];
        $adultGuest       = $cost['adultGuest'] ?? [];
        $additionalGuests = $cost['additionalGuests'] ?? [];
        $children         = $cost['children'] ?? [];
        $cleaning         = $cost['cleaning'] ?? [];

        return [
            'discounts'                => $snapshot['discount'] ?? [],
            'currencyCode'             => htmlspecialchars((string)($general['currencyCode'] ?? '')),
            'countNights'              => (int)($general['countNights'] ?? 0),
            'countGuestsBasePrice'     => (int)($adultGuest['countGuestsBasePrice'] ?? 0),
            'amountBaseGuests'         => $adultGuest['amountBaseGuests'] ?? 0,
            'nightsDetail'             => htmlspecialchars((string)($adultGuest['nightsDetail'] ?? '')),
            'countAdditionalGuests'    => (int)($additionalGuests['countAdditionalGuests'] ?? 0),
            'priceAdditionalGuests'    => $additionalGuests['priceAdditionalGuests'] ?? 0,
            'amountAdditionalGuests'   => $additionalGuests['amountAdditionalGuests'] ?? 0,
            'countChildren'            => (int)($children['countChildren'] ?? 0),
            'priceForChildren'         => $children['priceForChildren'] ?? 0,
            'amountChildren'           => $children['amountChildren'] ?? 0,
            'countCleaning'            => (int)($cleaning['countCleaning'] ?? 0),
            'priceCleaning'            => $cleaning['priceCleaning'] ?? 0,
            'amountCleaning'           => $cleaning['amountCleaning'] ?? 0,
            'countAdditionalCleaning'  => (int)($cleaning['countAdditionalCleaning'] ?? 0),
            'priceAdditionalCleaning'  => $cleaning['priceAdditionalCleaning'] ?? 0,
            'amountAdditionalCleaning' => $cleaning['amountAdditionalCleaning'] ?? 0,
            'countBedLinenChange'      => (int)($cleaning['countBedLinenChange'] ?? 0),
            'priceBedLinenChange'      => $cleaning['priceBedLinenChange'] ?? 0,
            'amountBedLinenChange'     => $cleaning['amountBedLinenChange'] ?? 0,
            'countAdditionalBedLinen'  => (int)($cleaning['countAdditionalBedLinenChange'] ?? 0),
            'amountAdditionalBedLinen' => $cleaning['amountAdditionalBedLinenChange'] ?? 0,
            'amountBeforeDiscount'     => $cost['amountBeforeDiscount'] ?? 0,
            'finalAmount'              => $cost['amount'] ?? 0,
        ];
    }

    public static function renderCostTable(array $snapshot): string
    {
        extract(self::extractCostVars($snapshot));

        $priceRowsHtml = '
            <tr>
                <td style="padding: 6px 0; font-size: 14px; color: #1a202c; border-bottom: 1px solid #f0f0f0;">
                    <span data-translate="templates.booking.confirmation.baseAmount"></span> (' . $countNights . ' {plural:night} / ' . $countGuestsBasePrice . ' {plural:guest})
                    ' . ($nightsDetail !== '' ? '<div style="font-size: 11px; color: #1a202c; margin-top: 2px;">' . $nightsDetail . '</div>' : '') . '
                </td>
                <td align="right" style="padding: 6px 0; font-size: 14px; color: #2c3e50; font-weight: bold; border-bottom: 1px solid #f0f0f0; white-space: nowrap;">
                    ' . $amountBaseGuests . ' ' . $currencyCode . '
                </td>
            </tr>';

        if ($countAdditionalGuests > 0 || $amountAdditionalGuests > 0) {
            $priceRowsHtml .= '
            <tr>
                <td style="padding: 6px 0; font-size: 14px; color: #1a202c; border-bottom: 1px solid #f0f0f0;">
                    <span data-translate="templates.booking.confirmation.additionalGuestsAmount"></span> (' . $countAdditionalGuests . ' {plural:guest} &times; ' . $countNights . ' {plural:night} &times; ' . $priceAdditionalGuests . ' ' . $currencyCode . ')
                </td>
                <td align="right" style="padding: 6px 0; font-size: 14px; color: #2c3e50; font-weight: bold; border-bottom: 1px solid #f0f0f0; white-space: nowrap;">
                    ' . $amountAdditionalGuests . ' ' . $currencyCode . '
                </td>
            </tr>';
        }

        if ($countChildren > 0 || $amountChildren > 0) {
            $priceRowsHtml .= '
            <tr>
                <td style="padding: 6px 0; font-size: 14px; color: #1a202c; border-bottom: 1px solid #f0f0f0;">
                    <span data-translate="templates.booking.confirmation.childrenAmount"></span> (' . $countChildren . ' {plural:child} &times; ' . $countNights . ' {plural:night} &times; ' . $priceForChildren . ' ' . $currencyCode . ')
                </td>
                <td align="right" style="padding: 6px 0; font-size: 14px; color: #2c3e50; font-weight: bold; border-bottom: 1px solid #f0f0f0; white-space: nowrap;">
                    ' . $amountChildren . ' ' . $currencyCode . '
                </td>
            </tr>';
        }

        if ($countCleaning > 0 || $amountCleaning > 0) {
            $priceRowsHtml .= '
            <tr>
                <td style="padding: 6px 0; font-size: 14px; color: #1a202c; border-bottom: 1px solid #f0f0f0;">
                    <span data-translate="templates.booking.confirmation.cleaning"></span>
                </td>
                <td align="right" style="padding: 6px 0; font-size: 14px; color: #2c3e50; font-weight: bold; border-bottom: 1px solid #f0f0f0; white-space: nowrap;">
                    ' . $amountCleaning . ' ' . $currencyCode . '
                </td>
            </tr>';
        }

        if ($countAdditionalCleaning > 0 || $amountAdditionalCleaning > 0) {
            $priceRowsHtml .= '
            <tr>
                <td style="padding: 6px 0; font-size: 14px; color: #1a202c; border-bottom: 1px solid #f0f0f0;">
                    <span data-translate="templates.booking.confirmation.countAdditionalCleaning"></span> (' . $countAdditionalCleaning . ' &times; ' . $priceAdditionalCleaning . ' ' . $currencyCode . ')
                </td>
                <td align="right" style="padding: 6px 0; font-size: 14px; color: #2c3e50; font-weight: bold; border-bottom: 1px solid #f0f0f0; white-space: nowrap;">
                    ' . $amountAdditionalCleaning . ' ' . $currencyCode . '
                </td>
            </tr>';
        }

        if ($countBedLinenChange > 0 || $amountBedLinenChange > 0) {
            $priceRowsHtml .= '
            <tr>
                <td style="padding: 6px 0; font-size: 14px; color: #1a202c; border-bottom: 1px solid #f0f0f0;">
                    <span data-translate="templates.booking.confirmation.bedLinenChangeFree"></span> (' . $countBedLinenChange . ' &times; ' . $amountBedLinenChange . ' ' . $currencyCode . ')
                </td>
                <td align="right" style="padding: 6px 0; font-size: 14px; color: #2c3e50; font-weight: bold; border-bottom: 1px solid #f0f0f0; white-space: nowrap;">0 ' . $currencyCode . '</td>
            </tr>';
        }

        if ($countAdditionalBedLinen > 0 || $amountAdditionalBedLinen > 0) {
            $priceRowsHtml .= '
            <tr>
                <td style="padding: 6px 0; font-size: 14px; color: #1a202c; border-bottom: 1px solid #f0f0f0;">
                    <span data-translate="templates.booking.confirmation.bedLinenChangeAdditional"></span> (' . $countAdditionalBedLinen . ' &times; ' . $priceBedLinenChange . ' ' . $currencyCode . ')
                </td>
                <td align="right" style="padding: 6px 0; font-size: 14px; color: #2c3e50; font-weight: bold; border-bottom: 1px solid #f0f0f0; white-space: nowrap;">
                    ' . $amountAdditionalBedLinen . ' ' . $currencyCode . '
                </td>
            </tr>';
        }

        $discountsHtml = '';
        if (!empty($discounts) && is_array($discounts)) {
            $discountsHtml .= '
            <tr>
                <td style="padding: 8px 0 4px 0; font-size: 13px; color: #1a202c;" data-translate="templates.booking.confirmation.amountBeforeDiscount"></td>
                <td align="right" style="padding: 8px 0 4px 0; font-size: 13px; color: #1a202c; white-space: nowrap;">' . $amountBeforeDiscount . ' ' . $currencyCode . '</td>
            </tr>';

            foreach ($discounts as $disc) {
                $title  = htmlspecialchars((string)($disc['titleDiscount'] ?? ''));
                $amount = $disc['discountAmount'] ?? 0;
                $discountsHtml .= '
                <tr>
                    <td style="padding: 4px 0; font-size: 13px; color: #15803d; font-weight: 600;">' . $title . '</td>
                    <td align="right" style="padding: 4px 0; font-size: 13px; color: #15803d; font-weight: bold; white-space: nowrap;">-' . $amount . ' ' . $currencyCode . '</td>
                </tr>';
            }
        }

        return <<<HTML
        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            {$priceRowsHtml}
            {$discountsHtml}
            <tr>
                <td style="padding: 12px 0 0 0; font-size: 16px; color: #2c3e50; font-weight: bold; border-top: 2px solid #e8ecef;" data-translate="templates.booking.confirmation.totalAmount"></td>
                <td align="right" style="padding: 12px 0 0 0; font-size: 18px; color: #15803d; font-weight: bold; border-top: 2px solid #e8ecef; white-space: nowrap;">{$finalAmount} {$currencyCode}</td>
            </tr>
        </table>
HTML;
    }

    public static function bookingConfirmation(array $snapshot, array $recordsBookings): string
    {

        extract(self::extractCostVars($snapshot));

        $languageId         = $recordsBookings[0]["languageId"];
        $canceled           = $recordsBookings[0]["canceled"];
        $reasonCancellation = $recordsBookings[0]["reasonCancellation"];
        $general = $snapshot['general'] ?? [];
        $cost    = $snapshot['cost'] ?? [];

        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "generalSettings", "columns" => "domain"],
            ],
            "tables" => ["generalSettings"],
        ];
        $recordsGeneralSettings = DataProvider::getInstance()->read($dataTemp);

        $cancelUrl =        $recordsGeneralSettings[0]["domain"] . "/cancel-booking.php?id=" . $general['accessCode'] . "&languageId=" . $languageId;
        $bookingId        = htmlspecialchars((string)($general['bookingId'] ?? ''));
        $dateBooking      = htmlspecialchars((string)($general['dateBooking'] ?? ''));
        $dateArrival      = htmlspecialchars((string)($general['dateArrival'] ?? ''));
        $dateDeparture    = htmlspecialchars((string)($general['dateDeparture'] ?? ''));
        $datePayment      = htmlspecialchars((string)($general['datePayment'] ?? ''));
        $dateCancellation = htmlspecialchars((string)($general['dateCancellation'] ?? ''));
        $checkInTime      = str_replace('-', ':', htmlspecialchars((string)($general['checkInTime'] ?? '')));
        $checkOutTime     = str_replace('-', ':', htmlspecialchars((string)($general['checkOutTime'] ?? '')));
        $apartmentName    = htmlspecialchars((string)($general['apartmentName'] ?? ''));
        $coordinates = htmlspecialchars((string)($general['coordinates'] ?? ''));
        $wishes           = htmlspecialchars((string)($general['wishes'] ?? ''));
        $freeCancelDays   = (int)($general['numberDaysFreeCancellation'] ?? 0);
        $linenInterval    = (int)($general['bedLinenChangeInterval'] ?? 0);

        $address     = htmlspecialchars((string)($general['address'][$languageId] ?? ''));
        $description = htmlspecialchars((string)($general['description'][$languageId] ?? ''));

        $guestName     = htmlspecialchars((string)($general['name'] ?? ''));
        $guestSurname  = htmlspecialchars((string)($general['surname'] ?? ''));
        $guestEmail    = htmlspecialchars((string)($general['email'] ?? ''));
        $guestTelegram = htmlspecialchars((string)($general['telegram'] ?? ''));
        $guestViber    = htmlspecialchars((string)($general['viber'] ?? ''));
        $ageChild      = htmlspecialchars((string)($general['ageChild'] ?? ''));
        $maxGuest      = htmlspecialchars((string)($general['maxGuest'] ?? ''));
        $maxChildren   = htmlspecialchars((string)($general['maxChildren'] ?? ''));

        $fullName = trim($guestName . ' ' . $guestSurname);

        $countAdultGuest    = (int)($cost['adultGuest']['countAdultGuest'] ?? 0);
        $countAdultAllGuest = $countAdultGuest + $countAdditionalGuests;
        $totalGuests        = $countAdultGuest + $countAdditionalGuests + $countChildren;

        $apartmentId = (int)($general['apartmentId'] ?? 1);
        $gf = new \App\GeneralFunctions;
        $footerContacts = $gf->getfooterContacts($languageId, $apartmentId);


        $statusHtml = '';
        if ((int)$reasonCancellation > 0) {
            $reasonKey = '';
            if ((int)$reasonCancellation === 1) {
                $reasonKey = 'enumeration.reasonCancellation.request';
            } elseif ((int)$reasonCancellation === 2) {
                $reasonKey = 'enumeration.reasonCancellation.prepayment';
            }

            $reasonTextHtml = $reasonKey !== ''
                ? '<strong data-translate="' . $reasonKey . '"></strong>'
                : '<strong>' . htmlspecialchars((string)$reasonCancellation, ENT_QUOTES, 'UTF-8') . '</strong>';

            $canceledDateHtml = !empty($canceled) ? ' (' . date('d.m.Y H:i', strtotime((string)$canceled)) . ')' : '';

            $statusHtml = '
        <span style="display: inline-block; background-color: #e74c3c; color: #ffffff; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
            <span data-translate="templates.booking.confirmation.canceledTitle"></span>' . $canceledDateHtml . '
        </span>
        <div style="margin-bottom: 10px; font-size: 13px; color: #e74c3c;">
            <span data-translate="templates.booking.confirmation.reasonCancellation"></span>: ' . $reasonTextHtml . '
        </div>';
        } else {

            $statusHtml = '
        <div style="margin-bottom: 12px;">
            <a href="' . $cancelUrl . '" target="_blank" style="display: inline-block; background-color: #ffffff; color: #e74c3c; border: 2px solid #e74c3c; text-decoration: none; font-size: 13px; font-weight: bold; padding: 7px 14px; border-radius: 6px;" data-translate="templates.booking.confirmation.cancelBooking"></a>
        </div>';
        }

        $guestCardHtml = '';
        if ($fullName !== '' || $guestEmail !== '' || $guestTelegram !== '' || $guestViber !== '') {
            $guestContacts = '';
            if ($guestEmail !== '') {
                $guestContacts .= '<p style="margin: 4px 0 0 0; font-size: 13px; color: #1a202c;">Email: <strong>' . $guestEmail . '</strong></p>';
            }
            if ($guestTelegram !== '') {
                $guestContacts .= '<p style="margin: 4px 0 0 0; font-size: 13px; color: #1a202c;">Telegram: <strong>' . $guestTelegram . '</strong></p>';
            }
            if ($guestViber !== '') {
                $guestContacts .= '<p style="margin: 4px 0 0 0; font-size: 13px; color: #1a202c;">Viber: <strong>' . $guestViber . '</strong></p>';
            }

            $guestCardHtml = '
                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">                                        
                                        ' . ($fullName !== '' ? '<h3 style="margin: 0 0 6px 0; color: #2c3e50; font-size: 17px; font-weight: bold;">' . $fullName . '</h3>' : '') . '
                                        ' . $guestContacts . '
                                    </td>
                                </tr>
                            </table>
                        </div>';
        }



        $addressHtml = '';
        if ($address !== '') {
            $addressHtml = '<p style="margin: 0 0 8px 0; font-size: 14px; color: #34495e; font-weight: bold;">' . $address . '</p>';
        }

        $descriptionHtml = '';
        if ($description !== '') {
            $descriptionHtml = '<p style="margin: 0 0 10px 0; font-size: 13px; color: #1a202c; line-height: 1.4;">' . nl2br($description) . '</p>';
        }

        $mapButtonHtml = '';
        if ($coordinates !== '') {
            $mapButtonHtml = '
            <div style="margin-top: 12px;">
                <a href="' . $coordinates . '" target="_blank" style="display: inline-block; background-color: #2980b9; color: #fffffe; border: 2px solid #5dade2; text-decoration: none; font-size: 13px; font-weight: bold; padding: 8px 14px; border-radius: 6px;" data-translate="templates.booking.confirmation.maps"></a>
            </div>';
        }

        $wishesHtml = '';
        if ($wishes !== '') {
            $wishesHtml = '
            <div style="margin-top: 14px; padding-top: 12px; border-top: 1px dashed #e0e0e0;">
                <p style="margin: 0 0 4px 0; font-size: 12px; color: #1a202c; text-transform: uppercase; font-weight: bold;" data-translate="templates.booking.confirmation.wishesTitle"></p>
                <p style="margin: 0; font-size: 14px; color: #2c3e50; font-style: italic;">' . $wishes . '</p>
            </div>';
        }

        $costTableHtml = self::renderCostTable($snapshot);
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @media screen and (max-width: 600px) {
            .mobile-bg-white {
                background-color: #ffffff !important;
            }
            .mobile-container {
                padding: 0 !important;
            }
            .mobile-card {
                width: 100% !important;
                max-width: 100% !important;
                box-sizing: border-box !important;
                margin: 0 0 8px 0 !important;
            }
            .mobile-table-card {
                border-left: none !important;
                border-right: none !important;
                border-top: none !important;
                border-bottom: 1px solid #e8ecef !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }
            .mobile-img {
                border-radius: 0 !important;
            }
        }


    @media print {
            body, .mobile-bg-white {
                background-color: #ffffff !important;
            }
            .mobile-container {
                padding: 0 !important;
            }
            .mobile-card {
                margin-bottom: 6px !important;
            }
            .mobile-table-card td {
                padding: 10px 14px !important;
            }
            .mobile-img {
                width: 260px !important;
                max-height: 170px !important;
                object-fit: cover !important;
            }
            .mobile-table-card tr,
            .mobile-table-card p,
            .mobile-table-card h3 {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }
        }


    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8;">

<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-bg-white" style="background-color: #f4f6f8;">
    <tr>
        <td align="center" class="mobile-container" style="padding: 20px 10px;">
            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px; font-family: Arial, sans-serif; color: #333333;">
                <tr>
                    <td style="padding: 0; text-align: left;">

                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 16px;">
                            <tr>
                                <td align="left" style="padding: 6px 4px;">
                                    <h2 style="color: #2c3e50; margin: 0; font-size: 24px; font-weight: bold; font-family: Arial, sans-serif;" data-translate="templates.booking.confirmation.title"></h2>
                                </td>
                            </tr>
                        </table>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="font-size: 14px; color: #1a202c; padding: 20px; font-family: Arial, sans-serif; text-align: left;">
                                        {$statusHtml}
                                        <span style="font-size: 16px; color: #333333; display: block; margin-bottom: 6px;">
                                            <span data-translate="templates.booking.confirmation.bookingId"></span>: <strong>{$bookingId}</strong>
                                        </span>
                                        <span style="color: #1a202c; display: block; font-size: 13px;">
                                            <span data-translate="templates.booking.confirmation.createdAt"></span>: {$dateBooking}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;">
                                <tr>
                                   <td align="center" style="padding: 15px; text-align: center; font-size: 0;">
                                        <img src="cid:apartment_main_photo" alt="{$apartmentName}" width="400" class="mobile-img" style="width: 400px; max-width: 100%; height: auto; display: block; margin: 0 auto; border-radius: 7px;" />
                                    </td>
                                </tr>
                            </table>
                        </div>

                        {$guestCardHtml}

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="font-size: 14px; font-family: Arial, sans-serif; text-align: left; padding: 20px;">
                                        <p style="margin: 0 0 10px 0; color: #1a202c; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; font-weight: bold;">
                                            <span data-translate="templates.booking.confirmation.dates"></span> ({$countNights} {plural:night})
                                        </p>
                                        <p style="margin: 0 0 10px 0; font-size: 14px; color: #2c3e50; line-height: 1.4;">
                                            <strong data-translate="templates.booking.confirmation.dateArrival"></strong>: {$dateArrival}<br>
                                            <span style="font-size: 12px; color: #1a202c;"><span data-translate="templates.booking.confirmation.checkInTime"></span>: {$checkInTime}</span>
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #2c3e50; line-height: 1.4;">
                                            <strong data-translate="templates.booking.confirmation.dateDeparture"></strong>: {$dateDeparture}<br>
                                            <span style="font-size: 12px; color: #1a202c;"><span data-translate="templates.booking.confirmation.checkOutTime"></span>: {$checkOutTime}</span>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="font-size: 14px; font-family: Arial, sans-serif; text-align: left; padding: 20px;">                                        
                                        <p style="margin: 0 0 8px 0; font-size: 14px; color: #333333;"><strong data-translate="templates.booking.confirmation.guestsCount"></strong>: {$totalGuests}</p>
                                        <p style="margin: 0 0 6px 0; font-size: 14px; color: #1a202c; padding-left: 10px;">&bull; <span data-translate="templates.booking.confirmation.countAdultGuest"></span>: {$countAdultAllGuest}</p>
                                        <p style="margin: 0; font-size: 14px; color: #1a202c; padding-left: 10px;">&bull; <span data-translate="templates.booking.confirmation.childrenCount"></span>: {$countChildren}</p>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">
                                        <h3 style="margin: 0 0 8px 0; color: #2c3e50; font-size: 18px; font-weight: bold;">{$apartmentName}</h3>
                                        {$addressHtml}
                                        {$descriptionHtml}
                                        {$mapButtonHtml}
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">
                                        <p style="margin: 0 0 10px 0; color: #1a202c; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; font-weight: bold;" data-translate="templates.booking.confirmation.accommodationLimits"></p>
                                        <p style="margin: 0 0 4px 0; font-size: 13px; color: #1a202c;">
                                            <span data-translate="templates.booking.confirmation.ageChild"></span>: {$ageChild} {plural:year}
                                        </p>
                                        <p style="margin: 0 0 4px 0; font-size: 13px; color: #1a202c;">
                                            <span data-translate="templates.booking.confirmation.maxGuest"></span>: {$maxGuest} {plural:person}
                                        </p>
                                        <p style="margin: 0; font-size: 13px; color: #1a202c;">
                                            <span data-translate="templates.booking.confirmation.maxChildren"></span>: {$maxChildren} {plural:child}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">
                                        <p style="margin: 0 0 10px 0; color: #1a202c; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; font-weight: bold;" data-translate="templates.booking.confirmation.additionalServices"></p>
                                        <p style="margin: 0 0 4px 0; font-size: 13px; color: #1a202c;">
                                            <span data-translate='["templates.booking.confirmation.bedLinenChangeInterval", {$linenInterval}]'></span>
                                        </p>
                                        <p style="margin: 0 0 4px 0; font-size: 13px; color: #1a202c;">
                                            <span data-translate="templates.booking.confirmation.costChangingBedlinen"></span>: {$priceBedLinenChange} {$currencyCode}
                                        </p>
                                        <p style="margin: 0 0 4px 0; font-size: 13px; color: #1a202c;">
                                            <span data-translate="templates.booking.confirmation.priceCleaning"></span>: {$priceCleaning} {$currencyCode}
                                        </p>
                                        <p style="margin: 0; font-size: 13px; color: #1a202c;">
                                            <span data-translate="templates.booking.confirmation.priceAdditionalCleaning"></span>: {$priceAdditionalCleaning} {$currencyCode}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">
                                        <p style="margin: 0 0 10px 0; color: #1a202c; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; font-weight: bold;" data-translate="templates.booking.confirmation.costCalculation"></p>
                                        {$costTableHtml}
                                        {$wishesHtml}
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">
                                        <p style="margin: 0 0 10px 0; color: #1a202c; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; font-weight: bold;" data-translate="templates.booking.confirmation.paymentInfo"></p>
                                        <p style="margin: 0 0 6px 0; font-size: 14px; color: #1a202c;">
                                            <strong data-translate="templates.booking.confirmation.datePayment"></strong>: {$datePayment}
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #1a202c;">
                                            <strong data-translate='["templates.booking.confirmation.numberDaysFreeCancellation", {$freeCancelDays}]'></strong>: {$dateCancellation}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td align="center" style="text-align: center; font-family: Arial, sans-serif; padding: 20px;">
                                        {$footerContacts}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

</body>
</html>
HTML;
    }
}
