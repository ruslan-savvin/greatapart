<?php



/**
 * invoices
DROP TRIGGER tr_invoices_before_insert;
CREATE DEFINER=`database_name`@`localhost` TRIGGER `tr_invoices_before_insert` BEFORE INSERT ON `invoices` FOR EACH ROW BEGIN
                
            SELECT id INTO @baseCode FROM currencies WHERE baseForCalculations = 1 LIMIT 1;
            SELECT baseCurrencyExchangeRates INTO @currentRate FROM currencies WHERE id = NEW.currencyId LIMIT 1;
            
            SET NEW.currencyBaseId = @baseCode;
            SET NEW.rate = IFNULL(@currentRate, 1);
            SET NEW.baseAmount = IFNULL(NEW.amount, 0) * NEW.rate;
            SET NEW.balance_to_pay = NEW.baseAmount - (NEW.total_paid + NEW.total_held);
        
            END;
 */
/**
 * bookings
 CREATE DEFINER=`database_name`@`localhost` TRIGGER `tr_bookings_before_insert` BEFORE INSERT ON `bookings` FOR EACH ROW BEGIN
                
            SELECT id INTO @baseCode FROM currencies WHERE baseForCalculations = 1 LIMIT 1;
            SELECT baseCurrencyExchangeRates INTO @currentRate FROM currencies WHERE id = NEW.currencyId LIMIT 1;
            
            SET NEW.currencyBaseId = @baseCode;
            SET NEW.rate = IFNULL(@currentRate, 1);
            SET NEW.baseAmount = IFNULL(NEW.amount, 0) * NEW.rate;
            SET NEW.balance_to_pay = NEW.baseAmount - (NEW.total_paid + NEW.total_held);
        
                SET NEW.countNights = DATEDIFF(NEW.dateDeparture, NEW.dateArrival);
                SELECT paymentDeferment, numberDaysFreeCancellation INTO @deferment, @freeCancelDays FROM apartments WHERE id = NEW.apartmentId;
                SET NEW.datePayment = DATE_ADD(CURDATE(), INTERVAL IFNULL(@deferment, 0) DAY);
                SET NEW.dateCancellation = DATE_ADD(CURDATE(), INTERVAL IFNULL(@freeCancelDays, 0) DAY);
            END;
 */
/**
 * bookings
 DROP TRIGGER tr_bookings_before_update;
CREATE DEFINER=`database_name`@`localhost` TRIGGER `tr_bookings_before_update` BEFORE UPDATE ON `bookings` FOR EACH ROW BEGIN
            IF (NEW.currencyId <> OLD.currencyId OR NEW.amount <> OLD.amount) THEN
                SELECT id INTO @baseCode FROM currencies WHERE baseForCalculations = 1 LIMIT 1;
                SELECT baseCurrencyExchangeRates INTO @currentRate FROM currencies WHERE id = NEW.currencyId LIMIT 1;
                
                SET NEW.currencyBaseId = @baseCode;
                SET NEW.rate = IFNULL(@currentRate, 1);
                SET NEW.baseAmount = IFNULL(NEW.amount, 0) * NEW.rate;
                SET NEW.balance_to_pay = NEW.baseAmount - (IFNULL(NEW.total_paid, 0) + IFNULL(NEW.total_held, 0));
            END IF;
        END;
 */
/**
 * bookings
 DROP TRIGGER tr_bookings_price_change;
CREATE DEFINER=`database_name`@`localhost` TRIGGER `tr_bookings_price_change` BEFORE UPDATE ON `bookings` FOR EACH ROW BEGIN
                IF OLD.baseAmount <> NEW.baseAmount THEN
                    SET NEW.balance_to_pay = NEW.baseAmount - (NEW.total_paid + NEW.total_held);
                END IF;
            END;
 */


namespace App;

use App\Templates\TemplateConfirmation;
use App\Templates\TemplateInvoice;


/*sudo apt-get update && sudo apt-get install -y wget fonts-dejavu-core fonts-liberation
wget -O chrome.deb "https://dl.google.com/linux/direct/google-chrome-stable_current_amd64.deb"
sudo apt-get install -y ./chrome.deb
rm -f chrome.deb
cd /var/www/siteName
composer require chrome-php/chrome
composer remove mpdf/mpdf*/
use HeadlessChromium\BrowserFactory;
use HeadlessChromium\Page;

class BookingManager
{
    public function __construct()
    {
        //
    }

    public function processPayments(array $data)
    {
        $hasSkippedPayments = false;
        $cashPayments = [];
        $paymentSystem = [];
        $fiscalReceipt = [];
        $wf = new WayForPay();
        if (!empty($data["queryData"]) && is_array($data["queryData"])) {
            foreach ($data["queryData"] as $payment) {
                $status = isset($payment["changed"]) ? (int)$payment["changed"] : 0;
                $hasId = isset($payment["id"]);
                if ($status === 1 && !$hasId) {
                    $isCash = isset($payment["paymentType"]) && (int)$payment["paymentType"] === 3;
                    if ($isCash) {
                        $cashPayments[] = $payment;
                    } else if (!$isCash && $wf->isPaymentSystemUsed()) {
                        $paymentSystem[] = $payment;
                    } else {
                        $hasSkippedPayments = true;
                        ReturnData::getInstance()->set("message.bookingManager.paymentSystemDisabledSkipped", ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                        continue;
                    }
                } else if ($status === 3 && $hasId && isset($payment["fiscalReceiptNumer"])) {
                    $fiscalReceipt[] = $payment;
                }
            }
        }
        if (count($cashPayments) === 0 && count($paymentSystem) === 0 && !$hasSkippedPayments && !$fiscalReceipt) {
            ReturnData::getInstance()->set("message.bookingManager.noData", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }

        if (count($paymentSystem) > 0) {
            $wf->processPaymentsWF($paymentSystem);
        }

        if (count($cashPayments) > 0) {
            $this->createCashPayment($cashPayments);
        }

        if (count($fiscalReceipt) > 0) {
            $this->saveReceipt($fiscalReceipt);
        }
    }

    function saveReceipt(array $fiscalReceipt)
    {
        $data = [
            "table" => "payments",
            "queryData" => $fiscalReceipt
        ];
        DataProvider::getInstance()->save($data);
        ReturnData::getInstance()->set(["message.bookingManager.dataUpdated"], ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
    }

    public function createCashPayment(array $data)
    {
        foreach ($data as $index => $row) {
            $invoiceId = (int)$row["invoiceId"];
            $currencyId = (int)$row["currencyId"];
            $amount = (int)$row["amount"];
            $status = $row["status"];
            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => [
                    "0" => ["action" => "+", "prefix" => "invoices", "columns" => "bookingId"],
                ],
                "tables" => ["invoices"],
                "where" => "WHERE invoices.id IN (" . $invoiceId . ")",
            ];
            $records = DataProvider::getInstance()->read($dataTemp);
            $bookingId = (int)$records[0]["bookingId"];
            $now = new \DateTime();
            $queryData = [
                "0" => [
                    "changed" => 1,
                    "invoiceId" => $invoiceId,
                    "currencyId" => $currencyId,
                    "amount" => $amount,
                    "bookingId" => $bookingId,
                    "date" => $now->format("Y-m-d H:i:s"),
                    "status" => $status,
                    "isManual" => 1,
                    "paymentType" => 3
                ]
            ];
            $dataTemp = [];
            $dataTemp = [
                "table" => "payments",
                "queryData" => $queryData
            ];
            DataProvider::getInstance()->save($dataTemp);
            $num = "№ " . $bookingId . "_" . $invoiceId . " " . $now->format("d-m-Y H:i:s");
            ReturnData::getInstance()->set(["message.bookingManager.paymentAddSuccess", $num], ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
    }

    public function openReceiptPdf(array $data, bool $isLocal = false)
    {
        $id = (int)$data["queryData"][0]["id"];
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "payments", "columns" => "fiscalReceiptNumer"],
            ],
            "tables" => ["payments"],
            "where" => "WHERE payments.id IN ({$id})"
        ];
        $recordsPayments = DataProvider::getInstance()->read($dataTemp);
        $fiscalReceiptNumer = $recordsPayments[0]["fiscalReceiptNumer"];
        $apiUrl = "https://web.cashdesk.com.ua/check/" . urlencode($fiscalReceiptNumer) . "/pdf";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
        $pdfData = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $isPdfSignature = (substr($pdfData, 0, 4) === "%PDF");
        if ($httpCode === 200 && strpos($contentType, "application/pdf") !== false && $isPdfSignature) {
            if ($isLocal) {
                return $pdfData;
            }
            ReturnData::getInstance()->setHeader("Content-Type: application/pdf", "application/pdf");
            ReturnData::getInstance()->set($pdfData, ReturnType::DATA, "", ReturnDirection::RETURNTOCLIENT);
        } else {
            if ($isLocal) {
                return false;
            }
            ReturnData::getInstance()->set("message.bookingManager.fiscalCheckUploadError", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }
    }

    public function sendReceipt(array $data)
    {
        $id = (int)$data["queryData"][0]["id"];
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "bookings", "columns" => "telegram,viber,email,languageId,apartmentId,name"],
            ],
            "tables" => ["payments", "bookings"],
            "join" => "LEFT JOIN bookings ON payments.bookingId = bookings.id",
            "where" => "WHERE payments.id IN ({$id})"
        ];
        $recordsPayments = DataProvider::getInstance()->read($dataTemp);
        $pdfData = $this->openReceiptPdf($data, true);
        $attachment = [
            "content" => $pdfData,
            "name" => "Receipt.pdf",
            "type" => "application/pdf",
            "encoding" => "base64"
        ];
        $languageId = $recordsPayments[0]["languageId"];
        $apartmentId = $recordsPayments[0]["apartmentId"];
        $localizationAp = new Localization($languageId, $apartmentId);
        $tl = <<<HTML
            <span data-translate='["apartments.individualTranslations.nameAdmin"]'></span>
        HTML;
        $trl = $localizationAp->translate($tl, true);
        $nameAdmin = $trl[0];

        $localization = new Localization($languageId);

        $tl = <<<HTML
            <span data-translate='["message.subject.fiscalReceipt"]'></span>
        HTML;
        $trl = $localization->translate($tl, true);
        $subject = $trl[0];

        $p1 = $recordsPayments[0]["name"];
        $tl = <<<HTML
            <span data-translate='["message.fiscalReceipt.send", "{$p1}", "{$nameAdmin}"]'></span>
        HTML;
        $trl = $localization->translate($tl, true);
        $message = $trl[0];

        $gf = new \App\GeneralFunctions;
        $footerContacts = $gf->getfooterContacts($languageId, $apartmentId);
        $config = [
            "emailSubject" => $subject,
            "messageEmail" => $this->wrapEmailMessage(nl2br($message . "\n" . $footerContacts)),
            "messageTelegram" => $message,
            "messageViber" => $message,
            "token" => ["telegram" => $recordsPayments[0]["telegram"], "viber" => $recordsPayments[0]["viber"], "email" => $recordsPayments[0]["email"]],
        ];
        $gf = new GeneralFunctions();
        $gf->sendMessage($config, $attachment);
    }

    public function sendConfirmation(array $data)
    {
        $id = (int)$data["queryData"][0]["id"];
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "bookings", "columns" => "snapshot,languageId,telegram,viber,email,canceled,reasonCancellation"],
            ],
            "tables" => ["bookings"],
            "where" => "WHERE bookings.id IN ({$id})"
        ];
        $recordsBookings = DataProvider::getInstance()->read($dataTemp);
        $snapshot = json_decode($recordsBookings[0]["snapshot"], true);
        $languageId = $recordsBookings[0]["languageId"];
        $apartmentId = $snapshot["general"]["apartmentId"];
        $localization = new Localization($languageId);
        $rawTemplate = call_user_func([TemplateConfirmation::class, "bookingConfirmation"], $snapshot, $recordsBookings);
        $localizedTemplate = $localization->translate($rawTemplate);
        $message = $localization->processAllPluralMarkers($localizedTemplate);
        $imagePath =  dirname(__DIR__) . "/public/image/apartment.webp";

        $imageDir = dirname(__DIR__, 1) . "/public/image";
        if (!is_dir($imageDir)) {
            mkdir($imageDir, 0775, true);
        }

        file_put_contents($imagePath, base64_decode($snapshot["files"]["mainFoto"]));
        $attachment = $this->makePdf($message, $snapshot["files"]["mainFoto"], "confirmation");
        $key = <<<HTML
            <span data-translate='["templates.booking.confirmation.greeting"]'></span>
        HTML;
        $trl = $localization->translate($key, true);

        $dataTemp = [];
        $dataTemp = [
            "emailSubject" => $trl[0],
            "messageEmail" => $message,
            "messageTelegram" => $trl[0],
            "messageViber" => $trl[0],
            "image" => ["imagePath" => $imagePath, "cid" => "apartment_main_photo",  "name" => "apartment.webp"],
            "token" => ["telegram" => $recordsBookings[0]["telegram"], "viber" => $recordsBookings[0]["viber"], "email" => $recordsBookings[0]["email"]],
        ];
        $gf = new GeneralFunctions();
        $gf->sendMessage($dataTemp, $attachment);
    }

    private function makePdf(string $html, string $photoBase64, string $name): array
    {
        if ($photoBase64 !== '') {
            $html = str_replace('cid:apartment_main_photo', 'data:image/webp;base64,' . $photoBase64, $html);
        } else {
            $html = preg_replace('/<img[^>]+src=["\']cid:apartment_main_photo["\'][^>]*>/i', '', $html);
        }
        $chromeBinary = $_ENV['CHROME_BINARY'] ?? getenv('CHROME_BINARY');
        $options = [
            'noSandbox' => true,
        ];
        if (PHP_OS_FAMILY !== 'Windows') {
            $options['userDataDir'] = '/tmp/chrome-php-profile';
            $options['customFlags'] = [
                '--disable-dev-shm-usage',
                '--disable-gpu',
            ];
        }
        $browserFactory = new BrowserFactory($chromeBinary);
        $browser = $browserFactory->createBrowser($options);
        try {
            $page = $browser->createPage();
            $page->setHtml($html, 15000, Page::LOAD);
            $pdf = $page->pdf([
                'printBackground' => true,
                'paperWidth'      => 8.27,
                'paperHeight'     => 11.69,
                'marginTop'       => 0.197,
                'marginBottom'    => 0.197,
                'marginLeft'      => 0.197,
                'marginRight'     => 0.197,
            ]);
            $pdfContent = base64_decode($pdf->getBase64());
        } finally {
            $browser->close();
        }
        return [
            "content"  => $pdfContent,
            "name"     => $name . ".pdf",
            "type"     => "application/pdf",
            "encoding" => "base64",
        ];
    }


    public function sendInvoice(array $data)
    {
        $id =  $data["queryData"][0]["id"];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "invoices", "columns" => "id AS invoiceId,invoiceLink,date,currencyId,amount"],
                "1" => ["action" => "+", "prefix" => "bookings", "columns" => "id AS bookingId,datePayment,dateArrival,dateDeparture,countNights,languageId,name,surname,telegram,viber,email"],
                "2" => ["action" => "+", "prefix" => "apartments", "columns" => "apartmentName,id AS apartmentId"],
                "3" => ["action" => "+", "prefix" => "currencies", "columns" => "currencyCode"],
            ],
            "tables" => ["invoices", "bookings", "apartments", "currencies"],
            "join" => "LEFT JOIN bookings ON invoices.bookingId = bookings.id
                       LEFT JOIN apartments ON apartments.id = bookings.apartmentId
                       LEFT JOIN currencies ON currencies.id = invoices.currencyId",
            "where" => "WHERE invoices.id IN (" . $id . ")",
        ];
        $records = DataProvider::getInstance()->read($dataTemp);
        $languageId = $records[0]["languageId"];
        $apartmentId = $records[0]["apartmentId"];
        $name = $records[0]["name"];
        $localization = new Localization($languageId, $apartmentId);
        $key = <<<HTML
            <span data-translate='["apartments.individualTranslations.nameAdmin"]'></span>
        HTML;
        $trl = $localization->translate($key, true);
        $nameAdmin = $trl[0];
        $apartmentName = $records[0]["apartmentName"];
        $countNights = $records[0]["countNights"];
        $dateArrival   = date("d.m.Y", strtotime($records[0]["dateArrival"]));
        $dateDeparture = date("d.m.Y", strtotime($records[0]["dateDeparture"]));
        $datePayment   = date("d.m.Y", strtotime($records[0]["datePayment"]));

        $localization = new Localization($languageId);
        $key = <<<HTML
            <span data-translate='["templates.booking.invoiceMessage", "{$name}", "{$apartmentName}", "{$datePayment}", "{$nameAdmin}"]'></span>
        HTML;
        $trl = $localization->translate($key, true);
        $message = $trl[0];
        $key = <<<HTML
            <span data-translate='["paymentInvoice.productName", "{$apartmentName}", "{$countNights}", "{$dateArrival}", "{$dateDeparture}"]'></span>
        HTML;
        $trl = $localization->translate($key, true);
        $subject = $trl[0];

        $key = <<<HTML
            <span data-translate='["templates.booking.invoiceUpload"]'></span>
        HTML;
        $trl = $localization->translate($key, true);
        $invoiceUpload = $trl[0];

        $gf = new \App\GeneralFunctions;
        $footerContacts = $gf->getfooterContacts($languageId, $apartmentId);

        if ($records[0]["invoiceLink"]) {
            $dataTemp = [];
            $dataTemp = [
                "emailSubject" => $subject,
                "messageEmail" => $this->wrapEmailMessage(nl2br($message . "\n" . $footerContacts) . "<br><div style='text-align: center;'><a href='" . $records[0]["invoiceLink"] . "' style='display: inline-block; padding: 10px 26px; background-color: #ffffff; color: #1a73e8 !important; border: 2px solid #1a73e8; font-size: 15px; font-weight: bold; text-decoration: none; border-radius: 6px;'>" . $invoiceUpload . "</a></div>"),
                "messageTelegram" => $subject . "\n\n" . $message . "\n" . $records[0]["invoiceLink"],
                "messageViber" => $subject . "\n\n" . $message . "\n" . $records[0]["invoiceLink"],
                "token" => ["telegram" => $records[0]["telegram"], "viber" => $records[0]["viber"], "email" => $records[0]["email"]],
            ];
            $gf = new GeneralFunctions();
            $gf->sendMessage($dataTemp);
        } else {
            $dataTemp = [];
            $localization = new Localization($languageId);
            $rawTemplate = call_user_func([TemplateInvoice::class, "paymentStub"], $records[0]);
            $localizedTemplate = $localization->translate($rawTemplate);
            $messageBody = $localization->processAllPluralMarkers($localizedTemplate);
            $dataTemp = [
                "emailSubject" => $subject,
                "messageEmail" => $this->wrapEmailMessage(nl2br($message . "\n" . $footerContacts))  . $messageBody,
                "messageTelegram" => $subject . "\n\n" . $message . "\n",
                "messageViber" => $subject . "\n\n" . $message . "\n",
                "token" => ["telegram" => $records[0]["telegram"], "viber" => $records[0]["viber"], "email" => $records[0]["email"]],
            ];
            $attachment = $this->makePdf($messageBody, "", "invoice");
            $gf = new GeneralFunctions();
            $gf->sendMessage($dataTemp, $attachment);
        }
        ReturnData::getInstance()->set("message.bookingManager.guestMessageSent", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
    }

    private function wrapEmailMessage(string $content): string
    {
        if (trim($content) === '') {
            return '';
        }
        return '<div style="max-width: 600px; margin: 16px auto; padding: 20px; background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #333333;">'
            . $content
            . '</div>';
    }

    public function sendMessage(array $data)
    {
        $id =  $data["queryData"][0]["id"];
        $subject = $data["queryData"][0]["subject"];
        $message = $data["queryData"][0]["message"];
        $records = null;
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "1" => ["action" => "+", "prefix" => "bookings", "columns" => "telegram,viber,email,languageId,apartmentId"],
            ],
            "tables" => ["bookings"],
            "where" => "WHERE bookings.id IN (" . $id . ")",
        ];
        $records = DataProvider::getInstance()->read($dataTemp);
        $gf = new \App\GeneralFunctions;
        $footerContacts = $gf->getfooterContacts($records[0]["languageId"], $records[0]["apartmentId"]);
        $dataTemp = [];
        $dataTemp = [
            "emailSubject" => $subject,
            "messageEmail" => $this->wrapEmailMessage(nl2br($message . "\n" . $footerContacts)),
            "messageTelegram" => $message,
            "messageViber" => $message,
            "token" => ["telegram" => $records[0]["telegram"], "viber" => $records[0]["viber"], "email" => $records[0]["email"]],
        ];
        $gf = new GeneralFunctions();
        $gf->sendMessage($dataTemp);
        ReturnData::getInstance()->set("message.bookingManager.guestMessageSent", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
    }

    public function createEditBooking(array $data, $isClientBooking = false)
    {
        $edit = [];
        $add = [];
        $userDetails = ["name" => false, "surname" => false, "languageId" => false];
        foreach ($data["queryData"] as $item) {
            if ((int)$item["changed"] === 3) {
                $edit[] = $item;
            } else if ((int)$item["changed"] === 1) {
                $add[] = $item;
            }
            foreach ($item as $key => $value) {
                if (array_key_exists($key, $userDetails)) {
                    $userDetails[$key] = $value;
                }
            }
        }
        $bookingId = 0;
        if (!empty($edit)) {
            $add = [];
            $allowedFields = [
                "id",
                "changed",
                "completed",
                "correction",
                "reasonCancellation",
                "languageId",
                "name",
                "surname",
                "wishes",
                "telegram",
                "viber",
                "email"
            ];
            $allowedKeys = array_flip($allowedFields);
            foreach ($edit as $index => $row) {
                $edit[$index] = array_intersect_key($row, $allowedKeys);
            }

            $dataTemp = ["table" => "bookings", "queryData" => $edit];
            DataProvider::getInstance()->save($dataTemp);
            $bookingId = $edit[0]["id"] ?? 0;
        }
        if (!empty($add)) {
            $isCallback = (bool) ($add[0]["iSchannelCallback"] ?? false);
            if (!$isCallback) {
                $this->validateBookingData($add);
            }
            $dateArrival = new \DateTime($add[0]["dateArrival"]);
            $dateDeparture = new \DateTime($add[0]["dateDeparture"]);
            $apartmentId = (int)$add[0]["apartmentId"];
            $add[0]["countCleaning"] = 1;

            // ==========================================
            //Uploading to channel manager            
            if (!$isCallback) {
                $dataTemp = [
                    [
                        "status" => "confirmed",
                        "arrival" => $add[0]["dateArrival"],
                        "departure" => $add[0]["dateDeparture"],
                        "numAdult" => $add[0]["countAdultGuest"],
                        "numChild" => $add[0]["countChildren"],
                        "firstName" => $add[0]["name"],
                        "lastName" => $add[0]["surname"]
                    ]
                ];
                $idChannel = "";
                $chm = new Bed24();
                if ($chm->isChanelManagerUsed()) {
                    if ($chm->isChanelManagerApartmentUsed($apartmentId) === true) {
                        $chm->sendToChannel($dataTemp, "bookings", $apartmentId);
                        $idChannel = ReturnData::getInstance()->get()["data"];
                    } else if (!$isClientBooking) {
                        ReturnData::getInstance()->set(["message.system.channelApartmentNotUsed", " - "], ReturnType::MESSAGE, "❗ ", ReturnDirection::USER);
                    }
                }
                $add[0]["bookingNumberChannelManager"] = $idChannel;
            }
            // ==========================================
            unset($add[0]["iSchannelCallback"]);
            $dataTemp = [
                "table" => "bookings",
                "queryData" => $add
            ];
            DataProvider::getInstance()->save($dataTemp); //write to the bookings table
            $bookingId = DataProvider::getInstance()->execResult["insertId"][0];
            $dataTemp = [];
            $dataSnapshot["general"] = [
                "bookingId" => $bookingId
            ];
            if (!$isCallback) {
                $this->calculateCost($dataSnapshot, []);
                $this->calculateDiscounts($dataSnapshot);
                $this->generateSnapshot($dataSnapshot);
            }
            $dataTemp = [];
            while ($dateArrival <= $dateDeparture) {
                $dataTemp[] = $dateArrival->format("Y-m-d");
                $dateArrival->modify("+1 day");
            }
            $queryData = [];
            $queryDataChannel = [];
            foreach ($dataTemp as $index => $date) {
                $queryData[(string)$index] = [
                    "changed" => 5,
                    "dateCalendar" => $date,
                    "apartmentId" => $apartmentId,
                    "bookingId" => $bookingId,
                ];
            }
            $dataTemp = [];
            $dataTemp = [
                "table" => "calendar",
                "index" => "code_date",
                "queryData" => $queryData
            ];
            DataProvider::getInstance()->save($dataTemp); //We store the booking link in the calendar table
        }
        if (!empty($edit)) {
            $mes = "message.bookingManager.bookingChanged";
            ReturnData::getInstance()->set($mes, ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
        if (!empty($add)) {
            if ($isClientBooking) {
                $name = $dataSnapshot["general"]["name"];
                $apartmentId = $dataSnapshot["general"]["apartmentId"];
                $languageId = $dataSnapshot["general"]["languageId"];
                $localizationAp = new Localization($languageId, $apartmentId);
                $tl = <<<HTML
                     <span data-translate='["apartments.individualTranslations.nameAdmin"]'></span>
                HTML;
                $trl = $localizationAp->translate($tl, true);
                $nameAdmin = $trl[0];

                $localization = new Localization($languageId);
                $tl = <<<HTML
                     <span data-translate='["message.bookingManager.bookingCreatedClient","{$name}","{$nameAdmin}"]'></span>
                HTML;
                $trl = $localization->translate($tl, true);

                $gf = new \App\GeneralFunctions;
                $footerContacts = $gf->getfooterContacts($languageId, $apartmentId);
                $mes = $trl[0] . "\n" . $footerContacts;
                ReturnData::getInstance()->clear(ReturnType::MESSAGE);
            } else {
                $mes = "message.bookingManager.bookingCreated";
            }
            ReturnData::getInstance()->set($mes, ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
    }

    private function validateBookingData(array $add)
    {
        $params = $add[0];
        $arrival = \DateTime::createFromFormat('!Y-m-d', (string) ($params["dateArrival"] ?? ""));
        $departure = \DateTime::createFromFormat('!Y-m-d', (string) ($params["dateDeparture"] ?? ""));
        if (
            !$arrival || $arrival->format('Y-m-d') !== ($params["dateArrival"] ?? "") ||
            !$departure || $departure->format('Y-m-d') !== ($params["dateDeparture"] ?? "") ||
            $departure <= $arrival
        ) {
            ReturnData::getInstance()->set("Check-in and check-out dates are not selected, or the date range is invalid", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        if (empty((int)($params["languageId"] ?? 0))) {
            ReturnData::getInstance()->set("No language selected", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        $apartmentId = (int)($params["apartmentId"] ?? 0);
        if (empty($apartmentId)) {
            ReturnData::getInstance()->set("No apartment selected", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        $dataTemp = [
            "queryParams" => [
                "select" => [
                    "0" => ["action" => "+", "prefix" => "calendar", "columns" => "minimumDays"],
                ],
                "tables" => ["calendar"],
                "where" => "WHERE calendar.apartmentId IN (" . $apartmentId . ") AND calendar.dateCalendar = {DATA_HERE/calendar.dateCalendar/" . $params["dateArrival"] . "}",
            ]
        ];
        $recordsCalendar = DataProvider::getInstance()->read($dataTemp);
        $selectedNights = (int)$arrival->diff($departure)->days;
        $minNights = (int)($recordsCalendar[0]["minimumDays"] ?? 1);
        if ($selectedNights < $minNights) {
            ReturnData::getInstance()->set("Minimum stay is {$minNights} nights; {$selectedNights} selected.", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        $dataTemp = [
            "queryParams" => [
                "select" => [
                    "0" => ["action" => "+", "prefix" => "apartments", "columns" => "maxGuest,maxChildren"],
                ],
                "tables" => ["apartments"],
                "where" => "WHERE apartments.id IN (" . $apartmentId . ")",
            ]
        ];
        $recordsApartments = DataProvider::getInstance()->read($dataTemp);
        $apartment = $recordsApartments[0] ?? [];
        $totalGuests = (int)($params["countAdultGuest"] ?? 0) + (int)($params["countChildren"] ?? 0);
        $maxGuests = (int)($apartment["maxGuest"] ?? 0);
        if ($totalGuests > $maxGuests) {
            ReturnData::getInstance()->set("Maximum is {$maxGuests} guests; {$totalGuests} selected.", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        $children = (int)($params["countChildren"] ?? 0);
        $maxChildren = (int)($apartment["maxChildren"] ?? 0);
        if ($children > $maxChildren) {
            ReturnData::getInstance()->set("Maximum is {$maxChildren} children; {$children} selected.", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        $dataTemp = [
            "queryParams" => [
                "select" => [
                    "0" => ["action" => "+", "prefix" => "bookings", "columns" => "id"],
                ],
                "tables" => ["bookings"],
                "where" => "WHERE bookings.apartmentId IN (" . $apartmentId . ") 
             AND bookings.dateArrival <  {DATA_HERE/bookings.dateArrival/" . $params["dateDeparture"] . "}
             AND bookings.dateDeparture > {DATA_HERE/bookings.dateDeparture/" . $params["dateArrival"] . "}
             AND bookings.canceled IS NULL"
            ]
        ];
        $recordsBookings = DataProvider::getInstance()->read($dataTemp);
        if (!empty($recordsBookings)) {
            ReturnData::getInstance()->set("message.bookingManager.bookingConflict", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }

        $apartmentId = (int)($add[0]["apartmentId"] ?? 0);

        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "imageResizes", "columns" => "id AS resizeId"],
                "1" => ["action" => "+", "prefix" => "images", "columns" => "id AS imageId"],
            ],
            "tables" => ["imageResizes", "images"],
            "join"   => "LEFT JOIN images ON images.resizeId = imageResizes.id 
                 AND images.apartmentId IN ({$apartmentId}) 
                 AND images.main = 1",
            "where"  => "WHERE imageResizes.sendPhoto = 1"
        ];
        $records = DataProvider::getInstance()->read($dataTemp);

        if (empty($records) || empty($records[0]["resizeId"]) || empty($records[0]["imageId"])) {
            ReturnData::getInstance()->set("message.bookingManager.sendPhotoNotFound", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }

        $fileName = $records[0]["imageId"] . ".webp";
        $imagePath = dirname(__DIR__) . "/images/gallery/" . $fileName;

        if (!file_exists($imagePath)) {
            ReturnData::getInstance()->set(["message.bookingManager.sendPhotoFileNotFound", $fileName], ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }
    }

    private function calculateCost(array &$dataSnapshot, array $previewData)
    {
        if (empty($previewData)) {
            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => [
                    "0" => ["action" => "+", "prefix" => "bookings", "columns" => "apartmentId,
                  countAdditionalBedLinenChange,countAdditionalCleaning,countAdultGuest,
                  countBedLinenChange,countCleaning,countChildren,countNights,currencyId,
                  dateArrival,dateDeparture,dateBooking,datePayment,dateCancellation,
                  languageId,wishes,name,surname,telegram,viber,email"],
                    "1" => ["action" => "+", "prefix" => "currencies", "columns" => "currencyCode,currencyExchangeRates"],
                    "2" => ["action" => "+", "prefix" => "calendar", "columns" => "minimumDays"],
                ],
                "tables" => ["bookings", "currencies", "calendar"],
                "join" => "LEFT JOIN currencies ON currencies.id = bookings.currencyId
                           LEFT JOIN calendar ON calendar.dateCalendar = bookings.dateArrival 
                                    AND calendar.apartmentId = bookings.apartmentId",
                "where" => "WHERE bookings.id IN (" . $dataSnapshot["general"]["bookingId"] . ")"
            ];
            $recordsBookings = DataProvider::getInstance()->read($dataTemp);
        } else {
            if (empty((int)($previewData["apartmentId"] ?? 0))) {
                ReturnData::getInstance()->set("No apartment selected", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
            }
            if (empty((int)($previewData["currencyId"] ?? 0))) {
                ReturnData::getInstance()->set("No currency selected", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
            }

            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => [
                    "0" => ["action" => "+", "prefix" => "currencies", "columns" => "currencyCode,currencyExchangeRates"],
                ],
                "tables" => ["currencies"],
                "where" => "WHERE currencies.id IN (" . (int)$previewData["currencyId"] . ")"
            ];
            $recordsCurrencies = DataProvider::getInstance()->read($dataTemp);

            $d1 = new \DateTime($previewData["dateArrival"]);
            $d2 = new \DateTime($previewData["dateDeparture"]);

            $recordsBookings = [[
                "apartmentId"                   => (int)$previewData["apartmentId"],
                "currencyId"                    => (int)$previewData["currencyId"],
                "currencyCode"                  => $recordsCurrencies[0]["currencyCode"],
                "currencyExchangeRates"         => $recordsCurrencies[0]["currencyExchangeRates"],
                "languageId"                    => (int)$previewData["languageId"],
                "dateArrival"                   => $previewData["dateArrival"],
                "dateDeparture"                 => $previewData["dateDeparture"],
                "countNights"                   => (int)$d1->diff($d2)->days,
                "countAdultGuest"               => (int)$previewData["countAdultGuest"],
                "countChildren"                 => (int)$previewData["countChildren"],
                "countCleaning"                 => 1,
                "countAdditionalCleaning"       => (int)($previewData["countAdditionalCleaning"] ?? 0),
                "countAdditionalBedLinenChange" => (int)($previewData["countAdditionalBedLinenChange"] ?? 0),
                "dateBooking"                   => date("Y-m-d H:i:s"),
                "datePayment"                   => "",
                "dateCancellation"              => "",
                "wishes"                        => "",
                "name"                          => "",
                "surname"                       => "",
                "telegram"                      => "",
                "viber"                         => "",
                "email"                         => "",
            ]];
        }

        $currencyCode = $recordsBookings[0]["currencyCode"];
        $currencyExchangeRates = $recordsBookings[0]["currencyExchangeRates"];
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "calendar", "columns" => "price,dateCalendar"],
            ],
            "tables" => ["calendar"],
            "where" => "WHERE calendar.apartmentId IN (" . $recordsBookings[0]["apartmentId"] . ") 
            AND calendar.dateCalendar >=  {DATA_HERE/bookings.dateArrival/" . $recordsBookings[0]["dateArrival"] . "}
            AND calendar.dateCalendar < {DATA_HERE/bookings.dateDeparture/" . $recordsBookings[0]["dateDeparture"] . "}"
        ];
        $recordsCalendar = DataProvider::getInstance()->read($dataTemp);
        $amountBaseGuests = 0;
        $nightsDetail = "";
        $tempDays = [];
        foreach ($recordsCalendar as $day) {
            $price = (int)$day['price'];
            $price = floor($price * $currencyExchangeRates);
            $dateRaw = $day["dateCalendar"];
            $amountBaseGuests += $price;
            $dateFormatted = date("d.m.y", strtotime($dateRaw));
            $tempDays[] = "• {$dateFormatted} — {$price} $currencyCode";
        }
        $nightsDetail = implode(" ", $tempDays);
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "apartments", "columns" => "*"],
            ],
            "tables" => ["apartments"],
            "where" => "WHERE apartments.id IN (" . $recordsBookings[0]["apartmentId"] . ")",
        ];
        $recordsApartments = DataProvider::getInstance()->read($dataTemp);
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "localization", "columns" => "languageId,textKey,textValue"],
            ],
            "tables" => ["localization"],
            "where" => "WHERE localization.apartmentId IN (" . $recordsBookings[0]["apartmentId"] . ")",
        ];
        $recordsLocalization = DataProvider::getInstance()->read($dataTemp);
        $countAdditionalGuests =  $recordsBookings[0]["countAdultGuest"] - $recordsApartments[0]["countGuestsBasePrice"];
        $recordsApartments[0]["priceAdditionalGuests"] = floor($recordsApartments[0]["priceAdditionalGuests"] * $currencyExchangeRates);
        if ($countAdditionalGuests > 0) {
            $amountExtraGuests = $recordsApartments[0]["priceAdditionalGuests"] * $countAdditionalGuests * $recordsBookings[0]["countNights"];
        } else {
            $countAdditionalGuests =  0;
            $amountExtraGuests = 0;
        }
        $recordsApartments[0]["priceForChildren"] = floor($recordsApartments[0]["priceForChildren"] * $currencyExchangeRates);
        $recordsApartments[0]["priceAdditionalCleaning"] = floor($recordsApartments[0]["priceAdditionalCleaning"]  * $currencyExchangeRates);
        $recordsApartments[0]["priceBedLinenChange"] = floor($recordsApartments[0]["priceBedLinenChange"]  * $currencyExchangeRates);
        $recordsApartments[0]["priceCleaning"] = floor($recordsApartments[0]["priceCleaning"]   * $currencyExchangeRates);
        $dataSnapshot["cost"]["adultGuest"]["countAdultGuest"] = $recordsBookings[0]["countAdultGuest"] - $countAdditionalGuests;
        $dataSnapshot["cost"]["adultGuest"]["nightsDetail"] = $nightsDetail;
        $dataSnapshot["cost"]["adultGuest"]["countGuestsBasePrice"] = $recordsApartments[0]["countGuestsBasePrice"];
        $dataSnapshot["cost"]["adultGuest"]["amountBaseGuests"] = $amountBaseGuests;
        $dataSnapshot["cost"]["additionalGuests"]["countAdditionalGuests"] = $countAdditionalGuests;
        $dataSnapshot["cost"]["additionalGuests"]["priceAdditionalGuests"] = $recordsApartments[0]["priceAdditionalGuests"];
        $dataSnapshot["cost"]["additionalGuests"]["amountAdditionalGuests"] = $amountExtraGuests;
        $dataSnapshot["cost"]["children"]["countChildren"] = $recordsBookings[0]["countChildren"];
        $dataSnapshot["cost"]["children"]["priceForChildren"] = $recordsApartments[0]["priceForChildren"];
        $dataSnapshot["cost"]["children"]["amountChildren"] = $recordsBookings[0]["countChildren"] * $recordsApartments[0]["priceForChildren"] * $recordsBookings[0]["countNights"];
        $dataSnapshot["cost"]["cleaning"]["countAdditionalCleaning"] = $recordsBookings[0]["countAdditionalCleaning"];
        $dataSnapshot["cost"]["cleaning"]["priceAdditionalCleaning"] = $recordsApartments[0]["priceAdditionalCleaning"];
        $dataSnapshot["cost"]["cleaning"]["amountAdditionalCleaning"] = $recordsBookings[0]["countAdditionalCleaning"] * $recordsApartments[0]["priceAdditionalCleaning"];
        $countBedLinenChange = (($recordsApartments[0]["bedLinenChangeInterval"] ?? 0) > 0) ? (int) floor($recordsBookings[0]["countNights"] / $recordsApartments[0]["bedLinenChangeInterval"]) : 0;
        $dataSnapshot["cost"]["cleaning"]["countBedLinenChange"] = $countBedLinenChange;
        $dataSnapshot["cost"]["cleaning"]["priceBedLinenChange"] = $recordsApartments[0]["priceBedLinenChange"];
        $dataSnapshot["cost"]["cleaning"]["amountBedLinenChange"] =  $countBedLinenChange * 0;
        $dataSnapshot["cost"]["cleaning"]["countAdditionalBedLinenChange"] = $recordsBookings[0]["countAdditionalBedLinenChange"];
        $dataSnapshot["cost"]["cleaning"]["amountAdditionalBedLinenChange"] = $recordsBookings[0]["countAdditionalBedLinenChange"] * $recordsApartments[0]["priceBedLinenChange"];
        $dataSnapshot["cost"]["cleaning"]["countCleaning"] = $recordsBookings[0]["countCleaning"];
        $dataSnapshot["cost"]["cleaning"]["priceCleaning"] = $recordsApartments[0]["priceCleaning"];
        $dataSnapshot["cost"]["cleaning"]["amountCleaning"] = $recordsBookings[0]["countCleaning"] * $recordsApartments[0]["priceCleaning"];
        $dataSnapshot["cost"]["amountBeforeDiscount"] = $dataSnapshot["cost"]["adultGuest"]["amountBaseGuests"] + $dataSnapshot["cost"]["additionalGuests"]["amountAdditionalGuests"]
            + $dataSnapshot["cost"]["children"]["amountChildren"] + $dataSnapshot["cost"]["cleaning"]["amountAdditionalCleaning"] +
            $dataSnapshot["cost"]["cleaning"]["amountBedLinenChange"]  +
            $dataSnapshot["cost"]["cleaning"]["amountCleaning"] + $dataSnapshot["cost"]["cleaning"]["amountAdditionalBedLinenChange"];
        $dataSnapshot["general"]["name"] = $recordsBookings[0]["name"];
        $dataSnapshot["general"]["surname"] = $recordsBookings[0]["surname"];
        $dataSnapshot["general"]["telegram"] = $recordsBookings[0]["telegram"];
        $dataSnapshot["general"]["viber"] = $recordsBookings[0]["viber"];
        $dataSnapshot["general"]["email"] = $recordsBookings[0]["email"];
        $dataSnapshot["general"]["currencyCode"] = $recordsBookings[0]["currencyCode"];
        $addressKey = "apartments.individualTranslations.address";
        $descriptionKey = "apartments.individualTranslations.description";
        foreach ($recordsLocalization as $item) {
            if ($item["textKey"] === $addressKey) {
                $dataSnapshot["general"]["address"][$item["languageId"]] = $item["textValue"];
            }
            if ($item["textKey"] === $descriptionKey) {
                $dataSnapshot["general"]["description"][$item["languageId"]] = $item["textValue"];
            }
        }
        $dataSnapshot["general"]["ageChild"] = $recordsApartments[0]["ageChild"];
        $dataSnapshot["general"]["maxGuest"] = $recordsApartments[0]["maxGuest"];
        $dataSnapshot["general"]["maxChildren"] = $recordsApartments[0]["maxChildren"];
        $dataSnapshot["general"]["countNights"] = $recordsBookings[0]["countNights"];
        $dataSnapshot["general"]["languageId"] = $recordsBookings[0]["languageId"];
        $dataSnapshot["general"]["currencyId"] = $recordsBookings[0]["currencyId"];
        $dataSnapshot["general"]["apartmentId"] = $recordsBookings[0]["apartmentId"];
        $dataSnapshot["general"]["wishes"] = $recordsBookings[0]["wishes"];
        $dataSnapshot["general"]["dateBooking"] = date("d.m.Y H:i", strtotime($recordsBookings[0]["dateBooking"]));
        $dataSnapshot["general"]["dateArrival"] = date("d.m.Y", strtotime($recordsBookings[0]["dateArrival"]));
        $dataSnapshot["general"]["dateDeparture"] = date("d.m.Y", strtotime($recordsBookings[0]["dateDeparture"]));
        $dataSnapshot["general"]["dateCancellation"] = date("d.m.Y", strtotime($recordsBookings[0]["dateCancellation"]));
        $dataSnapshot["general"]["datePayment"] = date("d.m.Y", strtotime($recordsBookings[0]["datePayment"]));
    }

    private function calculateDiscounts(array &$dataSnapshot)
    {
        $amountBeforeDiscount = $dataSnapshot["cost"]["amountBeforeDiscount"];
        $languageId = $dataSnapshot["general"]["languageId"];
        $currencyId = $dataSnapshot["general"]["currencyId"];
        $appliedDiscounts = [];
        // --- 1 Discount
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => ["0" => ["action" => "+", "prefix" => "discounts", "columns" => "minimumDaysDiscount, discount"]],
            "tables" => ["discounts"],
            "where" => "WHERE " . $dataSnapshot["general"]["countNights"] . " >= discounts.minimumDaysDiscount AND isDelete = 0",
            "orderBy" => "ORDER BY discounts.minimumDaysDiscount DESC",
            "limit" => "LIMIT 1"
        ];
        $recordsDiscounts = DataProvider::getInstance()->read($dataTemp);
        if (!empty($recordsDiscounts)) {
            $localization = new Localization($languageId);
            $tl = <<<HTML
                <span data-translate='["bookingManager.createBooking.titleDiscount", {$recordsDiscounts[0]["minimumDaysDiscount"]} , {$recordsDiscounts[0]["discount"]}]'></span>
            HTML;
            $trl = $localization->translate($tl, true);
            $title = $localization->processAllPluralMarkers($trl[0]);

            $discountPercent = $recordsDiscounts[0]["discount"];
            $discountAmount = ceil(($amountBeforeDiscount * $discountPercent) / 100);
            $appliedDiscounts[] = [
                "titleDiscount" => $title,
                "discountAmount" => $discountAmount
            ];
            $amountBeforeDiscount -= $discountAmount;
        }

        // --- 2 Discount (test)         
        /*  $localization = new Localization($languageId);
        $countNights = 10;
        $discountPercent = 5;
        $tl = <<<HTML
            <span data-translate='["Additional discount (from %s {plural:nightGen}) %s {plural:percent}", $countNights , {$discountPercent}]'></span>
        HTML;
        $trl = $localization->translate($tl, true);
        $title = $localization->processAllPluralMarkers($trl[0]);
        $discountAmount = ceil(($amountBeforeDiscount * $discountPercent) / 100);
        $appliedDiscounts[] = [
            "titleDiscount" => $title,
            "discountAmount" => $discountAmount
        ];
        $amountBeforeDiscount -= $discountAmount;*/

        $dataSnapshot["discount"] = $appliedDiscounts;
        $dataSnapshot["cost"]["amount"] = floor($amountBeforeDiscount);
    }

    private function generateSnapshot(array &$dataSnapshot)
    {
        $apartmentId = $dataSnapshot["general"]["apartmentId"];
        $bookingId = $dataSnapshot["general"]["bookingId"];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "apartments", "columns" => "apartmentName, bedLinenChangeInterval, checkInTime, checkOutTime, countGuestsBasePrice, coordinates, 
                maxChildren, maxGuest, numberDaysFreeCancellation, paymentDeferment"],
            ],
            "tables" => ["apartments"],
            "where" => "WHERE apartments.id IN (" . $apartmentId . ")",
        ];
        $recordsApartments = DataProvider::getInstance()->read($dataTemp);
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "imageResizes", "columns" => "id"],
            ],
            "tables" => ["imageResizes"],
            "where" => "WHERE imageResizes.sendPhoto = true"
        ];
        $recordsResizes = DataProvider::getInstance()->read($dataTemp);
        $resizeId = $recordsResizes[0]['id'] ?? null;
        if ($resizeId === null) {
            ReturnData::getInstance()->set("Image resize configuration not found for snapshot generation", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }

        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "images", "columns" => "id"],
            ],
            "tables" => ["images"],
            "where" => "WHERE images.apartmentId IN (" . $apartmentId . ") AND images.main = true AND  images.resizeId = " . $resizeId
        ];
        $recordsImages = DataProvider::getInstance()->read($dataTemp);
        $images = (!empty($recordsImages) && isset($recordsImages[0]["id"])) ? $recordsImages[0]["id"] . ".webp" : "";
        $imagePath = $images ? dirname(__DIR__) . "/images/gallery/" . $images : "";
        $imageData = (!empty($imagePath) && file_exists($imagePath))
            ? base64_encode(file_get_contents($imagePath))
            : "R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7";
        $dataSnapshot["general"]["accessCode"] = bin2hex(random_bytes(5));
        $dataSnapshot["general"] = array_merge($dataSnapshot["general"], $recordsApartments[0]);
        $dataSnapshot["files"]["mainFoto"] = $imageData;
        $jsonSnapshot = json_encode($dataSnapshot, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $dataTemp = [];
        $dataTemp = [
            "table" => "bookings",
            "queryData" => ["0" => [
                "changed" => 3,
                "id" => $bookingId,
                "snapshot" => $jsonSnapshot,
                "amount" => $dataSnapshot["cost"]["amount"]
            ]]
        ];
        DataProvider::getInstance()->save($dataTemp);
    }

    public function cancelBooking(array $data, $isClientBooking = false)
    {
        $id = (int)$data["queryData"][0]["id"];
        $isCallback = (bool) ($data["queryData"][0]["iSchannelCallback"] ?? false);
        $reasonCancellation = (int)($data["queryData"][0]["reasonCancellation"] ?? 0);
        if (!$isCallback && $reasonCancellation === 0) {
            ReturnData::getInstance()->set("message.bookingManager.noReasonCancellation", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "bookings", "columns" => "dateArrival,dateDeparture,apartmentId,bookingNumberChannelManager,reservationSource"],
            ],
            "tables" => ["bookings"],
            "where" => "WHERE bookings.id IN (" . $id . ")"
        ];
        $recordsBookings = DataProvider::getInstance()->read($dataTemp);
        if (!$isCallback && (string)($recordsBookings[0]["reservationSource"] ?? "") === "3") {
            ReturnData::getInstance()->set("message.bookingManager.editOnlyInChannelManager", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }

        $bookingNumberChannelManager = $recordsBookings[0]["bookingNumberChannelManager"];
        $apartmentId = $recordsBookings[0]["apartmentId"];
        $dateArrival = new \DateTime($recordsBookings[0]["dateArrival"]);
        $dateDeparture = new \DateTime($recordsBookings[0]["dateDeparture"]);
        $queryData = [];
        while ($dateArrival <= $dateDeparture) {
            $queryData[] = [
                "dateCalendar" => $dateArrival->format("Y-m-d"),
                "changed"      => 5,
                "bookingId"    => 0,
                "apartmentId"  => $apartmentId,
                "isUpdate" => 1
            ];
            $dateArrival->modify("+1 day");
        }
        $dataTemp = [];
        $dataTemp = [
            "table" => "calendar",
            "index" => "code_date",
            "queryData" => $queryData

        ];
        DataProvider::getInstance()->save($dataTemp);
        $currentDateTime = new \DateTime();
        $dt = $currentDateTime->format('Y-m-d H:i:s');
        $dataTemp = [];
        $dataTemp = [
            "table" => "bookings",
            "queryData" => ["0" => [
                "changed" => 3,
                "id" => $id,
                "reasonCancellation" => $reasonCancellation,
                "canceled" => $dt
            ]]
        ];
        DataProvider::getInstance()->save($dataTemp);
        // ==========================================

        if ($isCallback) return;

        //Uploading to channel manager
        if (!empty($bookingNumberChannelManager)) {
            $dataTemp = [
                [
                    "id" => $bookingNumberChannelManager,
                    "status" => "cancelled",
                ]
            ];
            $chm = new Bed24();
            if ($chm->isChanelManagerUsed()) {
                if ($chm->isChanelManagerApartmentUsed($apartmentId) === true) {
                    $chm->sendToChannel($dataTemp, "bookings");
                } else if (!$isClientBooking) {
                    ReturnData::getInstance()->set(["message.system.channelApartmentNotUsed", "-"], ReturnType::MESSAGE, "❗ ", ReturnDirection::USER);
                }
            }
        }
        // ==========================================
        if ($isClientBooking) {
            $mes = "forma.cancelBooking.message.success";
            ReturnData::getInstance()->clear(ReturnType::MESSAGE);
        } else {
            $mes = "message.bookingManager.reservationCanceled";
        }
        ReturnData::getInstance()->set($mes, ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
    }

    public function isPaymentSystemUsed()
    {
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "generalSettings", "columns" => "isPaymentSystemUsed"],
            ],
            "tables" => ["generalSettings"],
        ];
        $records = DataProvider::getInstance()->read($dataTemp);
        ReturnData::getInstance()->set(["isPaymentSystemUsed" => $records[0]["isPaymentSystemUsed"]], ReturnType::DATA, "", ReturnDirection::USER);
    }

    public function getBookingPreviewCost(array $data)
    {
        $auth = new Authorization();
        $auth->captcha($data, "PREVIEW_COST");

        $today = date('Y-m-d');
        $data["queryData"]["dateArrival"] = !empty($data["queryData"]["dateArrival"])
            ? date('Y-m-d', strtotime($data["queryData"]["dateArrival"]))
            : $today;

        $data["queryData"]["dateDeparture"] = !empty($data["queryData"]["dateDeparture"])
            ? date('Y-m-d', strtotime($data["queryData"]["dateDeparture"]))
            : $data["queryData"]["dateArrival"];
        $languageId = $data["queryData"]["languageId"];
        $dataSnapshot = [];
        $this->calculateCost($dataSnapshot, $data["queryData"]);
        $this->calculateDiscounts($dataSnapshot);

        $rawHtml = TemplateConfirmation::renderCostTable($dataSnapshot);
        $localization = new Localization($languageId);
        $localizedHtml = $localization->translate($rawHtml);
        $finalHtml = $localization->processAllPluralMarkers($localizedHtml);
        ReturnData::getInstance()->set(["html" => $finalHtml], ReturnType::DATA, "", ReturnDirection::USER);
    }

    public function createBooking(array $data)
    {
        $auth = new Authorization();
        $auth->captcha($data, "BOOKING_SUBMIT");

        $oneTimeCode = $data["queryData"][0]["oneTimeCode"];
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "messengers", "columns" => "token,type"],
            ],
            "tables" => ["messengers"],
            "where" => "WHERE messengers.password IN (" . $oneTimeCode . ")",
        ];
        $records = DataProvider::getInstance()->read($dataTemp);
        if (count($records) === 0) {
            ReturnData::getInstance()->set("message.bookingManager.invalidOneTimeCode", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }

        $allowedClientFields = [
            "apartmentId",
            "currencyId",
            "languageId",
            "dateArrival",
            "dateDeparture",
            "countAdultGuest",
            "countChildren",
            "countAdditionalCleaning",
            "countAdditionalBedLinenChange",
            "name",
            "surname",
            "wishes",
            "country"
        ];
        $data["queryData"] = [
            array_intersect_key($data["queryData"][0], array_flip($allowedClientFields))
        ];

        if ($records[0]["type"] === "V") {
            $data["queryData"][0]["viber"] = $records[0]["token"];
        } else if ($records[0]["type"] === "T") {
            $data["queryData"][0]["telegram"] = $records[0]["token"];
        } else if ($records[0]["type"] === "E") {
            $data["queryData"][0]["email"] = $records[0]["token"];
        }
        $data["queryData"][0]["changed"] = 1;
        $data["queryData"][0]["reservationSource"] = 1;
        if (!empty($data["queryData"][0]["dateArrival"])) {
            $data["queryData"][0]["dateArrival"] = date('Y-m-d', strtotime($data["queryData"][0]["dateArrival"]));
        }
        if (!empty($data["queryData"][0]["dateDeparture"])) {
            $data["queryData"][0]["dateDeparture"] = date('Y-m-d', strtotime($data["queryData"][0]["dateDeparture"]));
        }
        $this->createEditBooking($data, true);
    }

    public function requestOneTimeCode(array $data)
    {
        $auth = new Authorization();
        $auth->captcha($data, "REQUEST_ONE_TIME_CODE");
        $guestEmail = $data["queryData"]["guestEmail"];
        $languageId = $data["queryData"]["language"];
        $localization = new Localization($languageId);
        $tl = <<<HTML
            <span data-translate='["forma.bookingSettings.message.emailSubject"]'></span>
        HTML;
        $trl = $localization->translate($tl, true);
        $emailSubject = $trl[0];
        $pass = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        ob_start();
?>
        <div style="font-family:Arial,sans-serif;color:#1f2937;line-height:1.5;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 16px;">
                <tr>
                    <td style="background:#f3f4f6;border:1px solid #d1d5db;border-radius:8px;padding:12px 20px;font-family:Consolas,Menlo,monospace;font-size:28px;font-weight:700;letter-spacing:6px;color:#111827;"><?= $pass ?></td>
                </tr>
            </table>
        </div>
<?php
        $html = ob_get_clean();
        $dataTemp = [
            "table" => "messengers",
            "index" => "uniq_token_type",
            "queryData" => [
                "0" => [
                    "changed" => 5,
                    "type" => "E",
                    "token" => $guestEmail,
                    "password" => $pass,
                    "date" => date('Y-m-d H:i:s')
                ]
            ]
        ];
        DataProvider::getInstance()->save($dataTemp);
        $gf = new GeneralFunctions();
        $dataTemp = ["email" => $guestEmail, "emailSubject" => $emailSubject, "message" => $html, "emailSuccessfullySent" => "forma.bookingSettings.message.emailSent"];
        $gf->sendEmailMessage($dataTemp);
    }

    public function onlineCheckin(array $data)
    {
        $auth = new Authorization();
        $auth->captcha($data, "BOOKING_ONLINECHECKIN");

        $bookingCode = preg_replace('/[^a-zA-Z0-9]/', '', (string)($data["queryData"]["bookingCode"] ?? ""));
        $firstName   = trim((string)($data["queryData"]["firstName"] ?? ""));
        $surname     = trim((string)($data["queryData"]["surname"] ?? ""));
        $rawContent  = (string)($data["queryData"]["passportFile"]["content"] ?? "");
        $passportFile = $data["queryData"]["passportFile"] ?? [];

        if (empty($bookingCode)) {
            ReturnData::getInstance()->set("Empty or invalid booking access code in onlineCheckin", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        if (empty($firstName)) {
            ReturnData::getInstance()->set("Missing guest first name in onlineCheckin", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        if (empty($surname)) {
            ReturnData::getInstance()->set("Missing guest surname in onlineCheckin", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        if (empty($rawContent)) {
            ReturnData::getInstance()->set("Missing passport file content in onlineCheckin", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        $base64Clean = preg_replace('/^data:[^;]+;base64,/', '', $rawContent);
        $binaryData = base64_decode($base64Clean, true);
        if ($binaryData === false) {
            ReturnData::getInstance()->set("Invalid base64 file encoding in onlineCheckin", ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "bookings", "columns" => "id,snapshot"],
            ],
            "tables" => ["bookings"],
            "where" => "WHERE JSON_UNQUOTE(JSON_EXTRACT(bookings.snapshot, '$.general.accessCode')) IN ('" . $bookingCode . "')"
        ];
        $recordsBookings = DataProvider::getInstance()->read($dataTemp);
        if (empty($recordsBookings)) {
            ReturnData::getInstance()->set("Booking not found for access code: " . $bookingCode, ReturnType::THROW_EXCEPTION, "", ReturnDirection::LOG);
        }
        $bookingId = (int)$recordsBookings[0]["id"];
        $dataSnapshot = json_decode($recordsBookings[0]["snapshot"] ?? "{}", true) ?: [];
        if (!empty($dataSnapshot["files"]["document"])) {
            ReturnData::getInstance()->set("forma.onlineCheckin.message.success", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
            return;
        }
        $imageInfo = @getimagesizefromstring($binaryData);
        if ($imageInfo === false) {
            ReturnData::getInstance()->set("Uploaded file is not a valid image in onlineCheckin", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
        }
        [$width, $height] = $imageInfo;
        $maxSize = 400;
        $fileType = (string)($passportFile["type"] ?? $imageInfo["mime"] ?? "image/jpeg");
        $fileName = (string)($passportFile["name"] ?? "passport.jpg");

        if ($width > $maxSize || $height > $maxSize) {
            $srcImage = @imagecreatefromstring($binaryData);
            if ($srcImage === false) {
                ReturnData::getInstance()->set("Failed to create image resource in onlineCheckin", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
            }
            if ($width >= $height) {
                $newWidth  = $maxSize;
                $newHeight = (int)round($height * ($maxSize / $width));
            } else {
                $newHeight = $maxSize;
                $newWidth  = (int)round($width * ($maxSize / $height));
            }
            $resizedImage = imagescale($srcImage, $newWidth, $newHeight);
            ob_start();
            imagejpeg($resizedImage, null, 85);
            $binaryData = ob_get_clean();

            imagedestroy($srcImage);
            imagedestroy($resizedImage);

            $fileType = "image/jpeg";
            $fileName = pathinfo($fileName, PATHINFO_FILENAME) . ".jpg";
        }
        $patchJson = json_encode([
            "guestDocument" => [
                "firstName"  => $firstName,
                "surname"    => $surname,
                "uploadedAt" => date("Y-m-d H:i:s"),
            ],
            "files" => [
                "document" => [
                    "name"    => $fileName,
                    "type"    => $fileType,
                    "content" => base64_encode($binaryData),
                ]
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $sqlLink = (new SqlLink())->link;
        $stmt = $sqlLink->prepare("
                UPDATE `bookings`
                SET `snapshot` = JSON_MERGE_PATCH(COALESCE(`snapshot`, '{}'), CAST(? AS JSON))
                WHERE `id` = ?
                ");
        $stmt->bind_param("si", $patchJson, $bookingId);
        $stmt->execute();
        ReturnData::getInstance()->set("forma.onlineCheckin.message.success", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
    }



    public function onlineCancelBooking(array $data)
    {
        $auth = new Authorization();
        $auth->captcha($data, "BOOKING_ONLINECANCELBOOKING");
        $this->cancelBooking($data, true);
    }
}
