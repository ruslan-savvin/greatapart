<?php

namespace App\Templates;

class TemplateInvoice
{
    public static function paymentStub(array $invoiceData): string
    {
        $orderReference = htmlspecialchars((string)($invoiceData['bookingId'] . "_" . $invoiceData['invoiceId']));
        $rawDate     = (string)($invoiceData['date'] ?? '');
        $invoiceDate = $rawDate !== '' ? date('d.m.Y H:i:s', strtotime($rawDate)) : '';
        $amount         = htmlspecialchars((string)($invoiceData['amount'] ?? '0'));
        $currencyCode   = htmlspecialchars((string)($invoiceData['currencyCode'] ?? ''));
        $apartmentName  = htmlspecialchars((string)($invoiceData['apartmentName'] ?? ''));

        $dateArrival   = !empty($invoiceData['dateArrival']) ? date('d.m.Y', strtotime((string)$invoiceData['dateArrival'])) : '';
        $dateDeparture = !empty($invoiceData['dateDeparture']) ? date('d.m.Y', strtotime((string)$invoiceData['dateDeparture'])) : '';
        $countNights   = (int)($invoiceData['countNights'] ?? 0);

        $guestName    = htmlspecialchars((string)($invoiceData['name'] ?? ''));
        $guestSurname = htmlspecialchars((string)($invoiceData['surname'] ?? ''));
        $guestEmail   = htmlspecialchars((string)($invoiceData['email'] ?? ''));
        $telegram   = htmlspecialchars((string)($invoiceData['telegram'] ?? ''));
        $viber   = htmlspecialchars((string)($invoiceData['viber'] ?? ''));
        $fullName     = trim($guestName . ' ' . $guestSurname);

        $languageId = $invoiceData["languageId"];
        $apartmentId = $invoiceData["apartmentId"];
        $localization = new \App\Localization($languageId, $apartmentId);
        $key = <<<HTML
            <span data-translate='["templates.invoice.paymentDetails"]'></span>
        HTML;
        $trl = $localization->translate($key, true);
        $paymentDetails = nl2br($trl[0]);

        $guestCardHtml = '';
        if ($fullName !== '' || $guestEmail !== '') {
            $guestContacts = '';
            if ($guestEmail !== '') {
                $guestContacts .= '<p style="margin: 4px 0 0 0; font-size: 13px; color: #1a202c;">Email: <strong>' . $guestEmail . '</strong></p>';
            }
            if ($viber !== '') {
                $guestContacts .= '<p style="margin: 4px 0 0 0; font-size: 13px; color: #1a202c;">Viber: <strong>' . $viber . '</strong></p>';
            }
            if ($telegram !== '') {
                $guestContacts .= '<p style="margin: 4px 0 0 0; font-size: 13px; color: #1a202c;">Telegram: <strong>' . $telegram . '</strong></p>';
            }

            $guestCardHtml = '
                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">
                                        <p style="margin: 0 0 6px 0; color: #1a202c; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; font-weight: bold;" data-translate="templates.invoice.payer"></p>
                                        ' . ($fullName !== '' ? '<h3 style="margin: 0 0 4px 0; color: #2c3e50; font-size: 16px; font-weight: bold;">' . $fullName . '</h3>' : '') . '
                                        ' . $guestContacts . '
                                    </td>
                                </tr>
                            </table>
                        </div>';
        }

        $paymentDetailsHtml = '
                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px; border-left: 4px solid #2ecc71;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">
                                        <p style="margin: 0 0 10px 0; color: #1a202c; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; font-weight: bold;" data-translate="templates.invoice.paymentDetailsTitle"></p>
                                        <div style="font-size: 13px; color: #2c3e50; line-height: 1.7;" >' . $paymentDetails . '</div>
                                    </td>
                                </tr>
                            </table>
                        </div>';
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
        }

        @media print {
            body, .mobile-bg-white {
                background-color: #ffffff !important;
            }
            .mobile-container {
                padding: 0 !important;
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
                                    <h2 style="color: #2c3e50; margin: 0; font-size: 24px; font-weight: bold; font-family: Arial, sans-serif;" data-translate="templates.invoice.title"></h2>
                                </td>
                            </tr>
                        </table>

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="font-size: 14px; color: #1a202c; padding: 20px; font-family: Arial, sans-serif; text-align: left;">
                                        <span style="display: inline-block; background-color: #f39c12; color: #ffffff; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;" data-translate="templates.invoice.statusPending"></span>
                                        <span style="font-size: 16px; color: #333333; display: block; margin-bottom: 6px;">
                                            <span data-translate="templates.invoice.invoiceNumber"></span>: <strong>№ {$orderReference}</strong>
                                        </span>
                                        <span style="color: #1a202c; display: block; font-size: 13px;">
                                            <span data-translate="templates.invoice.createdAt"></span>: {$invoiceDate}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        {$guestCardHtml}

                        <div class="mobile-card" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="mobile-table-card" style="background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px;">
                                <tr>
                                    <td style="text-align: left; font-family: Arial, sans-serif; padding: 20px;">
                                        <p style="margin: 0 0 10px 0; color: #1a202c; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; font-weight: bold;" data-translate="templates.invoice.detailsTitle"></p>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="padding: 6px 0; font-size: 14px; color: #1a202c; border-bottom: 1px solid #f0f0f0;">
                                                    <strong>{$apartmentName}</strong> ({$countNights} {plural:night})
                                                    <div style="font-size: 12px; color: #64748b; margin-top: 2px;">{$dateArrival} &mdash; {$dateDeparture}</div>
                                                </td>
                                                <td align="right" style="padding: 6px 0; font-size: 14px; color: #2c3e50; font-weight: bold; border-bottom: 1px solid #f0f0f0; white-space: nowrap;">
                                                    {$amount} {$currencyCode}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 12px 0 0 0; font-size: 16px; color: #2c3e50; font-weight: bold; border-top: 2px solid #e8ecef;" data-translate="templates.invoice.totalAmount"></td>
                                                <td align="right" style="padding: 12px 0 0 0; font-size: 18px; color: #2ecc71; font-weight: bold; border-top: 2px solid #e8ecef; white-space: nowrap;">{$amount} {$currencyCode}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        {$paymentDetailsHtml}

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
