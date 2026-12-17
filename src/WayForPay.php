<?php

namespace App;

/**
 * payments
DROP TRIGGER tr_payments_before_insert;
CREATE DEFINER=`database_name`@`localhost` TRIGGER `tr_payments_before_insert` BEFORE INSERT ON `payments` FOR EACH ROW BEGIN
            SELECT id INTO @baseCode FROM currencies WHERE baseForCalculations = 1 LIMIT 1;
            SELECT baseCurrencyExchangeRates INTO @currentRate FROM currencies WHERE id = NEW.currencyId LIMIT 1;
            SET NEW.currencyBaseId = @baseCode;
            SET NEW.rate = IFNULL(@currentRate, 1);
            SET NEW.baseAmount = IFNULL(NEW.amount, 0) * NEW.rate;
        END;
 */
/** 
DROP TRIGGER tr_payments_full_recalc;
CREATE DEFINER=`database_name`@`localhost` TRIGGER `tr_payments_full_recalc` AFTER INSERT ON `payments` FOR EACH ROW BEGIN 
            UPDATE invoices i SET 
                i.total_paid = (
                    SELECT IFNULL(SUM(CASE 
                        WHEN status = "Approved" THEN baseAmount 
                        WHEN status = "Refunded" THEN -baseAmount 
                        ELSE 0 END), 0)
                    FROM payments WHERE invoiceId = i.id
                ),
                i.total_held = (
                    SELECT GREATEST(IFNULL(SUM(CASE 
                        WHEN status = "WaitingAuthComplete" THEN baseAmount 
                        WHEN status IN ("Approved", "Voided") THEN -baseAmount 
                        ELSE 0 END), 0), 0)
                    FROM payments WHERE invoiceId = i.id
                ),
                i.balance_to_pay = i.baseAmount - (i.total_paid + i.total_held)
            WHERE i.id = NEW.invoiceId;

            UPDATE bookings b SET 
                b.total_paid = (SELECT IFNULL(SUM(total_paid), 0) FROM invoices WHERE bookingId = b.id),
                b.total_held = (SELECT IFNULL(SUM(total_held), 0) FROM invoices WHERE bookingId = b.id),
                b.balance_to_pay = b.baseAmount - (SELECT IFNULL(SUM(total_paid + total_held), 0) FROM invoices WHERE bookingId = b.id)
            WHERE b.id = (SELECT bookingId FROM invoices WHERE id = NEW.invoiceId LIMIT 1);
         END;
 */

/**
          DROP TRIGGER tr_payments_full_recalc_delete;
CREATE DEFINER=`database_name`@`localhost` TRIGGER `tr_payments_full_recalc_delete` AFTER DELETE ON `payments` FOR EACH ROW BEGIN 
            UPDATE invoices i SET 
                i.total_paid = (
                    SELECT IFNULL(SUM(CASE 
                        WHEN status = "Approved" THEN baseAmount 
                        WHEN status = "Refunded" THEN -baseAmount 
                        ELSE 0 END), 0)
                    FROM payments WHERE invoiceId = i.id
                ),
                i.total_held = (
                    SELECT GREATEST(IFNULL(SUM(CASE 
                        WHEN status = "WaitingAuthComplete" THEN baseAmount 
                        WHEN status IN ("Approved", "Voided") THEN -baseAmount 
                        ELSE 0 END), 0), 0)
                    FROM payments WHERE invoiceId = i.id
                ),
                i.balance_to_pay = i.baseAmount - (i.total_paid + i.total_held)
            WHERE i.id = OLD.invoiceId;

            UPDATE bookings b SET 
                b.total_paid = (SELECT IFNULL(SUM(total_paid), 0) FROM invoices WHERE bookingId = b.id),
                b.total_held = (SELECT IFNULL(SUM(total_held), 0) FROM invoices WHERE bookingId = b.id),
                b.balance_to_pay = b.baseAmount - (SELECT IFNULL(SUM(total_paid + total_held), 0) FROM invoices WHERE bookingId = b.id)
            WHERE b.id = (SELECT bookingId FROM invoices WHERE id = OLD.invoiceId LIMIT 1);
         END;
 */
/**
 DROP TRIGGER tr_payments_full_recalc_update;
CREATE DEFINER=`database_name`@`localhost` TRIGGER `tr_payments_full_recalc_update` AFTER UPDATE ON `payments` FOR EACH ROW BEGIN 
            UPDATE invoices i SET 
                i.total_paid = (
                    SELECT IFNULL(SUM(CASE 
                        WHEN status = "Approved" THEN baseAmount 
                        WHEN status = "Refunded" THEN -baseAmount 
                        ELSE 0 END), 0)
                    FROM payments WHERE invoiceId = i.id
                ),
                i.total_held = (
                    SELECT GREATEST(IFNULL(SUM(CASE 
                        WHEN status = "WaitingAuthComplete" THEN baseAmount 
                        WHEN status IN ("Approved", "Voided") THEN -baseAmount 
                        ELSE 0 END), 0), 0)
                    FROM payments WHERE invoiceId = i.id
                ),
                i.balance_to_pay = i.baseAmount - (i.total_paid + i.total_held)
            WHERE i.id = NEW.invoiceId;

            UPDATE bookings b SET 
                b.total_paid = (SELECT IFNULL(SUM(total_paid), 0) FROM invoices WHERE bookingId = b.id),
                b.total_held = (SELECT IFNULL(SUM(total_held), 0) FROM invoices WHERE bookingId = b.id),
                b.balance_to_pay = b.baseAmount - (SELECT IFNULL(SUM(total_paid + total_held), 0) FROM invoices WHERE bookingId = b.id)
            WHERE b.id = (SELECT bookingId FROM invoices WHERE id = NEW.invoiceId LIMIT 1);
         END; 
 */
/**
WaitingAuthComplete	
Approved	
Refunded	
Voided
 */

class WayForPay
{

    private string $account;
    private string $secretKey;
    private string $url;
    private bool $isPaymentSystemUsed = false;

    public function __construct()
    {
        $this->url = "https://api.wayforpay.com/api";
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                0 => [
                    "action" => "+",
                    "prefix" => "generalSettings",
                    "columns" => "paymentProviderPassword,paymentProviderAccount,
            isPaymentSystemUsed ,paymentProviderPasswordTest,
            paymentProviderAccountTest,paymentProviderTestMode"
                ],
            ],
            "tables" => ["generalSettings"],
        ];
        $recordsGeneralSettings = DataProvider::getInstance()->read($dataTemp);
        if (count($recordsGeneralSettings) === 0) {
            ReturnData::getInstance()->set("message.wayForPay.PaymentSystemDisabled", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }
        $settings = $recordsGeneralSettings[0];
        $this->isPaymentSystemUsed = (bool) $settings["isPaymentSystemUsed"];

        if (!$this->isPaymentSystemUsed) {
            return;
        }

        $allMessage = [];
        if (isset($settings["paymentProviderTestMode"]) && $settings["paymentProviderTestMode"] === 1) {
            if (!empty($settings["paymentProviderAccountTest"]) && !empty($settings["paymentProviderPasswordTest"])) {
                $this->account = $settings["paymentProviderAccountTest"];
                $this->secretKey = $settings["paymentProviderPasswordTest"];
            } else {
                ReturnData::getInstance()->set("message.wayForPay.FieldsNotFilledTestMode", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
            }
        } else {
            if (!empty($settings["paymentProviderAccount"]) && !empty($settings["paymentProviderPassword"])) {
                $this->account = $settings["paymentProviderAccount"];
                $this->secretKey = $settings["paymentProviderPassword"];
            } else {
                ReturnData::getInstance()->set("message.wayForPay.fieldsNotFilledLiveMode", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
            }
        }
        if (isset($dataTemp["queryData"]) && is_array($dataTemp["queryData"])) {
            foreach ($dataTemp["queryData"] as $index => $row) {
                unset($dataTemp["queryData"][$index]["languageId"]);
            }
        }
    }


    public function isPaymentSystemUsed()
    {
        return $this->isPaymentSystemUsed;
    }

    public function getRate()
    {
        if (! $this->isPaymentSystemUsed()) return;
        $orderDate = time();
        $signature = hash_hmac("md5", $this->account . ";" . $orderDate, $this->secretKey);
        $data = [
            "apiVersion" => 1,
            "transactionType" => "CURRENCY_RATES",
            "merchantAccount" => $this->account,
            "orderDate" => $orderDate,
            "merchantSignature" => $signature
        ];
        $ch = curl_init($this->url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        $response = curl_exec($ch);
        $responseArr = json_decode($response, true);
        if ($responseArr === null || $responseArr["reasonCode"] !== 1100) {
            $mes = $responseArr["reason"] ?? "Server not responding";
            ReturnData::getInstance()->set(["message.wayForPay.currenciesNotUpdated", $mes], ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                0 => ["action" => "+", "prefix" => "currencies", "columns" => "id,currencyCode,baseWebsite"],
            ],
            "tables" => ["currencies"],
            "where" => "WHERE currencies.isDelete <> 1"
        ];
        $recordsCurrencies = DataProvider::getInstance()->read($dataTemp);
        if (count($recordsCurrencies) === 0) {
            ReturnData::getInstance()->set("message.wayForPay.currenciesNotUpdatedTableNotFilled", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }
        $baseCurrencyExchangeRates = 0;
        $currencyDateTemp = date("Y-m-d H:i:s");
        foreach ($recordsCurrencies as &$currency) {
            $currencyCode = $currency["currencyCode"];
            $currencyRate = $responseArr["rates"][$currencyCode] ?? 1;
            if ($currency["baseWebsite"] === 1) {
                $baseCurrencyExchangeRates = $currencyRate;
            }
            $currency["baseCurrencyExchangeRates"] = $currencyRate;
            $currency["currencyDate"] = $currencyDateTemp;
            $currency["changed"] = 3;
        }
        $isErr = false;
        if ($baseCurrencyExchangeRates === 0) {
            ReturnData::getInstance()->set("message.wayForPay.attributeNotSetBaseForSite", ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
            $isErr = true;
        }
        foreach ($recordsCurrencies as &$currency) {
            $currencyRate = $currency["baseCurrencyExchangeRates"];
            $currency["currencyExchangeRates"] = round($baseCurrencyExchangeRates / $currencyRate, 2);
            unset($currency["currencyCode"]);
        }
        unset($currency);
        $dataTemp = [];
        $dataTemp = [
            "table" => "currencies",
            "queryData" => $recordsCurrencies
        ];
        DataProvider::getInstance()->save($dataTemp);
        if ($isErr === false) {
            ReturnData::getInstance()->set("message.wayForPay.currenciesUpdated", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        } else {
            ReturnData::getInstance()->set("message.wayForPay.currenciesPartiallyUpdated", ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
        }
    }

    public function processInvoices(array $data)
    {
        $object = $data["queryData"];
        $tableName = $data["table"];
        if (count($object) === 0 or count($object[0]) === 0) {
            ReturnData::getInstance()->set("message.wayForPay.noDataToSave", ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
        }
        $toInsert = [];
        $toDelete = [];
        foreach ($object as $row) {
            $status = isset($row["changed"]) ? (int) $row["changed"] : 0;
            $hasId = isset($row["id"]);
            switch (true) {
                case (($status === 1) && !$hasId):
                    //Insert: if status is 1 AND id key DOES NOT exist
                    $toInsert[] = $row;
                    break;
                case ($status === 2 && $hasId):
                    //Delete: if status is 2 AND id key EXISTS
                    $toDelete[] = $row;
                    break;
            }
        }
        if (count($toInsert) !== 0) {
            $this->createInvoice($tableName, $toInsert);
        }
        if (count($toDelete) !== 0) {
            $this->deleteInvoice($tableName, $toDelete);
        }
    }

    public function createInvoice(string $tableName, array $object)
    {
        foreach ($object as $index => $row) {
            $bookingId = (int)$row["parentId"];
            $currencyId = (int)$row["currencyId"];
            $languageId = (int)$row["languageId"];
            $invoiceType = $this->isPaymentSystemUsed() ? ((int)($row["invoiceType"] ?? 0) ?: 1) : 1;
            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => [
                    "0" => ["action" => "+", "prefix" => "bookings", "columns" => "id,dateArrival,dateDeparture,
                            countNights,name,surname,amount,email"],
                    "1" => ["action" => "+", "prefix" => "languages", "columns" => "languageCode,id AS languageId"],
                    "2" => ["action" => "+", "prefix" => "currencies", "columns" => "currencyCode, id AS currencyId"],
                    "3" => ["action" => "+", "prefix" => "apartments", "columns" => "apartmentName"],
                    "4" => ["action" => "+", "prefix" => "generalSettings", "columns" => "testDomain,domain"],
                ],
                "tables" => ["bookings", "languages", "currencies", "apartments", "generalSettings", "users"],
                "join" => "LEFT JOIN languages ON languages.id = COALESCE({DATA_HERE/languages.id/" . $languageId . "}, bookings.languageId)
             LEFT JOIN currencies ON currencies.id = COALESCE({DATA_HERE/currencies.id/" . $currencyId . "}, bookings.currencyId)
             LEFT JOIN apartments ON bookings.apartmentId = apartments.id             
             LEFT JOIN generalSettings ON 1=1",
                "where" => "WHERE bookings.id IN (" . $bookingId . ")",
            ];
            $recordsBooking = DataProvider::getInstance()->read($dataTemp);
            $recordBooking = $recordsBooking[0];
            $now = new \DateTime();
            $orderDateWfp = $now->getTimestamp();
            if (DataProvider::getInstance()->environment === "development") {
                $domain = $recordBooking["testDomain"] ?? "";
            } else {
                $domain = $recordBooking["domain"] ?? "";
            }
            $currency = $recordBooking["currencyCode"];
            $language = $recordBooking["languageCode"];
            $amount = (float)($row["amount"] ?? $recordBooking["amount"]);
            $email = $recordBooking["email"] ?? '';
            $departureTimestamp = strtotime($recordBooking["dateDeparture"]) + 86400;
            $secondsToLive = $departureTimestamp - time();
            if ($secondsToLive < 86400) {
                $secondsToLive = 86400;
            }
            $queryData = [
                "0" => [
                    "changed" => 1,
                    "date" => $now->format("Y-m-d H:i:s"),
                    "currencyId" => $recordBooking["currencyId"],
                    "languageId" => $recordBooking["languageId"],
                    "bookingId" => $bookingId,
                    "invoiceLink" => "",
                    "amount" => $amount,
                    "invoiceType" => $invoiceType
                ]
            ];
            $dataTemp = [];
            $dataTemp = [
                "table" => "invoices",
                "queryData" => $queryData
            ];
            DataProvider::getInstance()->save($dataTemp);
            $invoiceId = DataProvider::getInstance()->execResult["insertId"][0];
            $orderReference = $bookingId . "_" . $invoiceId;
            $num = "№ " . $orderReference . " " . $now->format("d-m-Y H:i:s");
            if ($invoiceType < 2) {
                //ReturnData::getInstance()->set(["message.wayForPay.internalInvoiceSuccessfullyGenerated", $num], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                ReturnData::getInstance()->set(["message.wayForPay.invoiceSuccessfullyGenerated", $num], ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
                continue;
            }

            $p1 = $recordBooking["apartmentName"];
            $p2 = $recordBooking["countNights"];
            $p3 = date("d.m.Y", strtotime($recordBooking["dateArrival"]));
            $p4 = date("d.m.Y", strtotime($recordBooking["dateDeparture"]));
            $localization = new Localization($languageId);
            $tl = <<<HTML
                <span data-translate='["paymentInvoice.productName", "{$p1}", {$p2}, "{$p3}", "{$p4}"]'></span>
            HTML;
            $trl = $localization->translate($tl, true);
            $productName = $localization->processAllPluralMarkers($trl[0]);
            $productCount = 1;
            $productPrice = $amount;
            $signString = implode(";", [
                $this->account,
                $domain,
                $orderReference,
                $orderDateWfp,
                $amount,
                $currency,
                $productName,
                $productCount,
                $productPrice
            ]);
            $signature = hash_hmac("md5", $signString, $this->secretKey);
            $requestData = [
                "transactionType" => "CREATE_INVOICE",
                "merchantAccount" => $this->account,
                "merchantDomainName" => $domain,
                "merchantSignature" => $signature,
                "apiVersion" => 1,
                "orderReference" => $orderReference,
                "orderDate" => $orderDateWfp,
                "orderTimeout" => (int)$secondsToLive,
                "amount" => $amount,
                "currency" => $currency,
                "language" => $language,
                "productName" => [$productName],
                "productCount" => [$productCount],
                "productPrice" => [$productPrice],
                "clientFirstName" => $recordBooking["name"],
                "clientLastName" => $recordBooking["surname"],
                "clientEmail" => $email,
                "serviceUrl" => $domain . "/src/GatewayPublicData.php?action=payments/callback"
            ];
            $ch = curl_init($this->url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
            $response = curl_exec($ch);
            $responseArr = json_decode($response, true);
            if ($responseArr === null || $responseArr["reasonCode"] !== 1100) {
                $mes = $responseArr["reason"] ?? "Server not responding";
                ReturnData::getInstance()->set(["message.wayForPay.invoiceNotGenerated", $num, $mes], ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
            }
            $invoiceUrl = $responseArr["invoiceUrl"];
            /**invoiceUrl ="https://secure.wayforpay.com/invoice/ibe7296ea07bc"
             * reason ="Ok"
             * reasonCode =1100
             * qrCode ="https://wayforpay.com/qr/img/ibe7296ea07bc?type=i&size=200"*/

            $dataTemp = [];
            $dataTemp = [
                "table" => "invoices",
                "queryData" => [
                    "0" => [
                        "changed" => 3,
                        "id" => $invoiceId,
                        "invoiceLink" => $invoiceUrl,
                    ]
                ]
            ];
            DataProvider::getInstance()->save($dataTemp);
            ReturnData::getInstance()->set(["message.wayForPay.invoiceSuccessfullyGenerated", $num], ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
    }

    private function deleteInvoice(string $tableName, array $object)
    {
        foreach ($object as $index => $row) {
            $invoiceId = (int)(int)$row["id"];
            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => [
                    "0" => ["action" => "+", "prefix" => "invoices", "columns" => "id,bookingId,date,invoiceType"],
                    "1" => ["action" => "+", "prefix" => "generalSettings", "columns" => "domain"],
                    "2" => ["action" => "+", "prefix" => "payments", "columns" => "id AS paymentsId"],
                ],
                "tables" => ["invoices", "generalSettings", "payments"],
                "join" => "LEFT JOIN generalSettings ON 1=1 
                       LEFT JOIN payments ON payments.invoiceId = invoices.id",
                "where" => "WHERE invoices.id IN (" . $invoiceId . ")",
            ];
            $records = DataProvider::getInstance()->read($dataTemp);
            $invoiceType = (int) $records[0]["invoiceType"];
            [
                "id" => $orderReference,
                "paymentsId" => $paymentsId,
                "bookingId" => $bookingId,
                "date" => $date
            ] = $records[0];
            $num = "№ " . $bookingId . "_" . $orderReference . " " . date("d_m_Y", strtotime($date));
            if ($paymentsId !== null) {
                ReturnData::getInstance()->set(["message.wayForPay.invoiceCannotBeDeletedWithTransactions", $num], ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
            }

            if ($this->isPaymentSystemUsed() && $invoiceType === 2) {
                $signString = implode(";", [
                    $this->account,
                    $bookingId . "_" . $orderReference
                ]);
                $signature = hash_hmac("md5", $signString, $this->secretKey);
                $requestData = [
                    "transactionType" => "REMOVE_INVOICE",
                    "merchantAccount" => $this->account,
                    "merchantSignature" => $signature,
                    "orderReference" => $bookingId . "_" . $orderReference,
                    "apiVersion" => 1
                ];
                $ch = curl_init($this->url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
                curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
                $response = curl_exec($ch);
                $responseArr = json_decode($response, true);
                if ($responseArr === null || $responseArr["reasonCode"] !== 1100) {
                    if ($responseArr["reasonCode"] === 1127) {
                        ReturnData::getInstance()->set($responseArr["reason"] . " " . $num, ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                    } else {
                        $mes = $responseArr["reason"] ?? "Server not responding";
                        ReturnData::getInstance()->set(["message.wayForPay.invoiceNotDeleted", $num, $mes], ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::USER);
                    }
                }
            }
            $dataTemp = [];
            $dataTemp = [
                "table" => "invoices",
                "queryData" => [
                    "0" => [
                        "changed" => 2,
                        "id" => $invoiceId
                    ]
                ]
            ];
            DataProvider::getInstance()->save($dataTemp);
            ReturnData::getInstance()->set(["message.wayForPay.invoiceSuccessfullyDeleted", $num], ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
    }

    public function paymentsCallback(array $data)
    {
        //4111 1111 1111 1111
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                0 => [
                    "action" => "+",
                    "prefix" => "generalSettings",
                    "columns" => "paymentProviderPassword,paymentProviderAccount,
                isPaymentSystemUsed ,paymentProviderPasswordTest,
                paymentProviderAccountTest,paymentProviderTestMode"
                ],
            ],
            "tables" => ["generalSettings"]
        ];
        $recordsGeneralSettings = DataProvider::getInstance()->read($dataTemp);
        if ((int)$recordsGeneralSettings[0]["paymentProviderTestMode"] === 1) {
            $this->account = $recordsGeneralSettings[0]["paymentProviderAccountTest"];
            $this->secretKey = $recordsGeneralSettings[0]["paymentProviderPasswordTest"];
        } else {
            $this->account = $recordsGeneralSettings[0]["paymentProviderAccount"];
            $this->secretKey = $recordsGeneralSettings[0]["paymentProviderPassword"];
        }
        $signString = implode(";", [
            $data["merchantAccount"],
            $data["orderReference"],
            $data["amount"],
            $data["currency"],
            $data["authCode"],
            $data["cardPan"],
            $data["transactionStatus"],
            $data["reasonCode"]
        ]);
        $signature = hash_hmac("md5", $signString, $this->secretKey);
        if ($data["merchantSignature"] === $signature) {
            $necessaryStatuses = [
                "WaitingAuthComplete",
                "Approved",
                "Refunded",
                "Voided",
            ];
            if (!in_array($data["transactionStatus"], $necessaryStatuses)) {
                $mes = "Payments callback. The status is not processed as unnecessary. Transaction status: " . $data["transactionStatus"];
                ReturnData::getInstance()->set($mes, ReturnType::MESSAGE, "❗ ", ReturnDirection::LOG);
                $this->terminate($data);
                return;
            }
            $mes = "Payments callback. The signature is correct. Transaction status: " . $data["transactionStatus"];
            ReturnData::getInstance()->set($mes, ReturnType::MESSAGE, "❗ ", ReturnDirection::LOG);
            $orderReference = explode("_", $data["orderReference"]);
            $bookingId = $orderReference[0];
            $invoiceId  = $orderReference[1];
            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => [
                    0 => [
                        "action" => "+",
                        "prefix" => "currencies",
                        "columns" => "id"
                    ],
                ],
                "tables" => ["currencies"],
                "where" => "WHERE currencies.currencyCode IN (" . $data["currency"] . ")"
            ];
            $records = DataProvider::getInstance()->read($dataTemp);
            if (count($records) === 0) {
                $mes = "Payments callback. Currency not found: " . $data["currency"];
                ReturnData::getInstance()->set($mes, ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
            }
            $currencyId = $records[0]["id"];
            $statusMap = [
                "Approved"            => 1,
                "WaitingAuthComplete" => 2,
                "Voided"              => 3,
                "Refunded"            => 4,
            ];
            $textStatus = $data["transactionStatus"];
            $statusId = $statusMap[$textStatus];
            if ($statusId === 2 || $statusId === 3) {
                $paymentType = 1;
            } else {
                $paymentType = 2;
            }
            $queryData = [
                "0" => [
                    "changed" => 1,
                    "invoiceId" => $invoiceId,
                    "currencyId" => $currencyId,
                    "amount" => $data["amount"],
                    "date" => date("Y-m-d H:i:s"),
                    "status" => $statusId,
                    "isManual" => 0,
                    "bookingId" => $bookingId,
                    "paymentType" => $paymentType
                ],
            ];
            $dataTemp = [
                "table" => "payments",
                "queryData" => $queryData,
            ];
            (new Log())->set($dataTemp);
            DataProvider::getInstance()->save($dataTemp);
            $this->terminate($data);
        } else {
            $mes = "Payments callback. Invalid signature. Transaction status: " . $data["transactionStatus"];
            ReturnData::getInstance()->set($mes, ReturnType::THROW_EXCEPTION, "❗ ", ReturnDirection::LOG);
        }
    }

    private function terminate(array $data)
    {
        $time = time();
        $resSignString = implode(";", [$data["orderReference"], "accept", $time]);
        $resSignature = hash_hmac("md5", $resSignString, $this->secretKey);
        $dataTemp = [
            "orderReference" => $data["orderReference"],
            "status"         => "accept",
            "time"           => $time,
            "signature"      => $resSignature
        ];
        ReturnData::getInstance()->setHeader("Content-Type: application/json", "application/pdf");
        ReturnData::getInstance()->set(json_encode($dataTemp), ReturnType::DATA, "", ReturnDirection::RETURNTOCLIENT);

        $mes = "[Notification to the provider] Accept transaction data";
        ReturnData::getInstance()->set($mes, ReturnType::MESSAGE, "", ReturnDirection::LOG);
    }

    public function processPaymentsWF(array $data)
    {
        $settledList = [];
        $refundedList = [];
        $statusMap = [
            1 => "SETTLE", // Final hold capture (settlement)
            4 => "REFUND", // Hold cancellation or direct payment refund
        ];

        foreach ($data as $row) {
            $invoiceId = (int)$row["invoiceId"];
            $status = (int)$row["status"];
            $paymentType = (int)$row["paymentType"];

            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => [
                    0 => [
                        "action" => "+",
                        "prefix" => "invoices",
                        "columns" => "bookingId,date,amount,currencyId"
                    ],
                ],
                "tables" => ["invoices"],
                "where" => "WHERE invoices.id IN ({$invoiceId})",
            ];
            $records = DataProvider::getInstance()->read($dataTemp);

            $bookingId = (int)$records[0]["bookingId"];
            $date = $records[0]["date"];
            $num = "№ " . $bookingId . "_" . $invoiceId . " " . date("d_m_Y", strtotime($date));

            if ($paymentType === 1) {
                // Hold
                $amount = (float)$records[0]["amount"];
                $currencyId = (int)$records[0]["currencyId"];
            } else if ($paymentType === 2) {
                // Available
                $amount = (float)$row["amount"];
                $currencyId = (int)$row["currencyId"];
            } else {
                ReturnData::getInstance()->set(["message.wayForPay.paymentSkipped", $num], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                continue;
            }

            if (!isset($statusMap[$status])) {
                ReturnData::getInstance()->set(["message.wayForPay.paymentSkipped", $num], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                continue;
            }

            $dataTemp = [];
            $dataTemp["queryParams"] = [
                "select" => [
                    0 => [
                        "action" => "+",
                        "prefix" => "currencies",
                        "columns" => "currencyCode"
                    ],
                ],
                "tables" => ["currencies"],
                "where" => "WHERE currencies.id IN ({$currencyId})",
            ];
            $records = DataProvider::getInstance()->read($dataTemp);
            $currency = $records[0]["currencyCode"] ?? "";

            $fullOrderReference = $bookingId . "_" . $invoiceId;
            $signString = implode(";", [
                $this->account,
                $fullOrderReference,
                $amount,
                $currency
            ]);
            $signature = hash_hmac("md5", $signString, $this->secretKey);

            $transactionType = $statusMap[$status];
            $requestData = [
                "transactionType"   => $transactionType,
                "merchantAccount"   => $this->account,
                "merchantSignature" => $signature,
                "orderReference"    => $fullOrderReference,
                "amount"            => $amount,
                "currency"          => $currency,
                "apiVersion"        => 1
            ];
            if ($transactionType === "REFUND") {
                $requestData["comment"] = ($paymentType === 1) ? "Cancel hold" : "Refund";
            }

            $ch = curl_init($this->url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
            $response = curl_exec($ch);
            $responseArr = json_decode($response, true);

            if ($responseArr === null || ($responseArr["reasonCode"] ?? null) !== 1100) {
                $mes = $responseArr["reason"] ?? "Server not responding";
                $errorKey = ($transactionType === "SETTLE")
                    ? "message.wayForPay.fundsForInvoiceNotSettled"
                    : "message.wayForPay.fundsForInvoiceNotRefunded";
                ReturnData::getInstance()->set([$errorKey, $num, $mes], ReturnType::MESSAGE, "❗ ", ReturnDirection::USER);
                continue;
            }

            if ($transactionType === "SETTLE") {
                $settledList[] = $num;
            } else {
                $refundedList[] = $num;
            }
        }

        if (count($settledList) > 0) {
            ReturnData::getInstance()->set(["message.wayForPay.fundsForInvoiceSuccessfullySettled", implode(", ", $settledList)], ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }

        if (count($refundedList) > 0) {
            ReturnData::getInstance()->set(["message.wayForPay.fundsForInvoiceSuccessfullyRefunded", implode(", ", $refundedList)], ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
        }
    }
}
