<?php



namespace App;

class SystemManager
{
    public function __construct() {}

    public function rebuildSite()
    {
        ReturnData::getInstance()->set("message.system.rebuildSiteSuccess", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
    }

    public function updateCalendar()
    {
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                0 => ["action" => "+", "prefix" => "apartments", "columns" => "id,apartmentName,numberDaysCalendar,minimumDays,price"],
            ],
            "tables" => ["apartments"],
            "where" => "WHERE apartments.isGeneral <> 1 AND apartments.isDelete <> 1",
        ];
        $recordsApartments = DataProvider::getInstance()->read($dataTemp);
        $dataTemp = [];
        $dataTemp["table"] = "calendar";
        $dataTemp["extraParameter"] = ["ignore" => true];
        $isErr = false;
        foreach ($recordsApartments as $apartment) {
            $numberDaysCalendar = $apartment["numberDaysCalendar"];
            $minimumDays = $apartment["minimumDays"];
            $price = $apartment["price"];
            if ($numberDaysCalendar === 0) {
                ReturnData::getInstance()->set(["message.system.apartmentDaysEmpty", $apartment["apartmentName"]], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                $isErr = true;
                continue;
            }
            if ($minimumDays === 0) {
                ReturnData::getInstance()->set(["message.system.apartmentMinDaysEmpty", $apartment["apartmentName"]], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                $isErr = true;
                continue;
            }
            if ($price === 0) {
                ReturnData::getInstance()->set(["message.system.apartmentPriceEmpty", $apartment["apartmentName"]], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                $isErr = true;
                continue;
            }
            $date = new \DateTime();
            for ($i = 0; $i < $numberDaysCalendar; $i++) {
                $dataTemp["queryData"][] = [
                    "changed" => 1,
                    "apartmentId" => $apartment["id"],
                    "dateCalendar" => $date->format("Y-m-d"),
                    "price" => $price,
                    "minimumDays" => $minimumDays,
                    "isUpdate" => 1,
                ];
                $date->modify("+1 day");
            }
        }
        if (isset($dataTemp["queryData"]) && count($dataTemp["queryData"]) > 0) {
            DataProvider::getInstance()->save($dataTemp);
            if ($isErr === true) {
                ReturnData::getInstance()->set("message.system.calendarPartiallyUploaded", ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
            } else {
                ReturnData::getInstance()->set("message.system.calendarUploaded", ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
            }
        } else if (!isset($dataTemp["queryData"]) or count($dataTemp["queryData"]) === 0) {
            ReturnData::getInstance()->set("message.system.calendarNotUploaded", ReturnType::MESSAGE, "❗ ", ReturnDirection::USER);
        }
    }

    public function channelSetCalendar()
    {
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                0 => ["action" => "+", "prefix" => "apartments", "columns" => "id AS apartmentId,apartmentName"],
                1 => ["action" => "+", "prefix" => "", "columns" => "MIN(prices.channelPriceName) AS namePrice"]
            ],
            "tables" => ["apartments", "prices"],
            "join" => "LEFT JOIN prices ON apartments.id = prices.apartmentId AND prices.isDelete <> 1",
            "where" => "WHERE apartments.isGeneral <> 1 AND apartments.isDelete <> 1",
            "groupBy" => "GROUP BY apartments.id,apartments.numberDaysCalendar",
        ];
        $recordsApartments = DataProvider::getInstance()->read($dataTemp);
        $isErr = false;
        $isActionChanel = false;
        $chm = new Bed24();
        if (!$chm->isChanelManagerUsed()) {
            return;
        }
        foreach ($recordsApartments as $apartment) {
            $apartmentId = $apartment["apartmentId"];
            if (!$chm->isChanelManagerApartmentUsed($apartmentId)) {
                ReturnData::getInstance()->set(["message.system.channelApartmentNotUsed", $apartment["apartmentName"]], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
                continue;
            }

            $isActionChanel = true;
            if ($apartment["namePrice"] === null || $apartment['namePrice'] === "") {
                $isErr = true;
                ReturnData::getInstance()->set(["message.system.channelPriceTableNotFilled", $apartment["apartmentName"]], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
            }
            if (empty($chm->getRoomId($apartmentId))) {
                $isErr = true;
                ReturnData::getInstance()->set(["message.system.channelRoomIdEmpty", $apartment["apartmentName"]], ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
            }
        }
        if (!$isActionChanel) {
            if (empty($recordsApartments)) {
                ReturnData::getInstance()->set("message.system.noApartmentsForChannelSync", ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
            }
            return;
        }
        if ($isErr === true) {
            ReturnData::getInstance()->set("message.system.channelExchangeFailed", ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
            return;
        }
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                "0" => ["action" => "+", "prefix" => "calendar", "columns" => "id,dateCalendar,closed,price"],
                "1" => ["action" => "+", "prefix" => "apartments", "columns" => "id AS apartmentId,roomIdChanelManager"],
                "2" => ["action" => "+", "prefix" => "", "columns" => "IF(calendar.minimumDays = 0, 1, calendar.minimumDays) AS minStay"],
                "3" => ["action" => "+", "prefix" => "prices", "columns" => "channelPriceName,currencyId,percent,discount"],
                "4" => ["action" => "+", "prefix" => "currencies", "columns" => "currencyExchangeRates"],
            ],
            "tables" => ["calendar", "apartments", "prices", "currencies"],
            "join" => "LEFT JOIN apartments ON calendar.apartmentId = apartments.id
                                LEFT JOIN prices ON calendar.apartmentId = prices.apartmentId AND prices.isDelete <> 1 
                                LEFT JOIN currencies ON prices.currencyId = currencies.id",
            "where" => "WHERE calendar.isUpdate = 1 
                                AND calendar.dateCalendar >= CURRENT_DATE
                                AND apartments.isApartmentChanelManagerUsed = 1
                                AND prices.channelPriceName IS NOT NULL"
        ];
        $records = DataProvider::getInstance()->read($dataTemp);
        if (!empty($records)) {
            $gf = new GeneralFunctions();
            $channelStructure = $gf->getChannelStructure($records);
            $chm->sendToChannel($channelStructure, "calendar");
        }
        $records = array_map(function ($item) {
            return [
                "id" => $item["id"],
                "changed" => 3,
                "isUpdate" => 0
            ];
        }, $records);
        $dataTemp = [];
        $dataTemp = [
            "table" => "calendar",
            "queryData" => $records
        ];
        if (count($records) > 0) {
            DataProvider::getInstance()->save($dataTemp);
        } else {
            $mes = "message.system.noDataToSaveChannelCalendar";
            ReturnData::getInstance()->set($mes, ReturnType::MESSAGE, "⚠️ ", ReturnDirection::USER);
        }
    }

    public function scheduled($data)
    {
        $this->updateCalendar();
        (new WayForPay())->getRate();
        $this->channelSetCalendar();
        $dataTemp = [];
        $dataTemp["queryParams"] = [
            "select" => [
                0 => ["action" => "+", "prefix" => "users", "columns" => "telegram,viber,email,languageId"],
            ],
            "tables" => ["tasks", "users"],
            "join" => "LEFT JOIN users ON tasks.userId = users.id ",
            "where" => "WHERE tasks.task = 1",
        ];
        $recordsTasks = DataProvider::getInstance()->read($dataTemp);
        $unique = [];
        foreach ($recordsTasks as $value) {
            $langId = (int)($value["languageId"] ?? 1);
            foreach (["telegram", "viber", "email"] as $platform) {
                $code = trim((string)($value[$platform] ?? ""));
                if ($code !== "") {
                    $unique[$platform . "_" . $code . "_" . $langId] = [
                        $platform,
                        $code,
                        $langId,
                    ];
                }
            }
        }
        $mes = ["message.system.taskSuccessfully", date("H:i:s d.m.Y")];
        $rawMessages = ReturnData::getInstance()->get()["message"] ?? [];
        array_unshift($rawMessages, ["✅ ", $mes]);
        $localizedByLang = [];
        $uniqueLangIds = array_unique(array_column($unique, 2));
        foreach ($uniqueLangIds as $langId) {
            $localization = new Localization($langId);
            $lines = [];
            foreach ($rawMessages as $item) {
                $icon = $item[0] ?? "";
                $parts = is_array($item[1]) ? $item[1] : [$item[1]];
                $inside = '"' . implode('","', $parts) . '"';
                if (isset($item[2]) && $item[2] !== '') {
                    $inside .= is_numeric($item[2]) ? ", {$item[2]}" : ", \"{$item[2]}\"";
                }
                $res = (array) $localization->translate("<span data-translate='[{$inside}]'></span>", true);
                $lines[] = $icon . ($res[0] ?? "");
            }
            $localizedByLang[$langId] = [
                "subject" => $lines[0] ?? "",
                "body"    => implode("\n", $lines),
            ];
        }
        $gf = new GeneralFunctions();
        foreach ($unique as [$platform, $code, $languageId]) {
            $body = $localizedByLang[$languageId]["body"];
            $subject = $localizedByLang[$languageId]["subject"];
            $gf->sendMessage([
                "emailSubject"    => $subject,
                "messageEmail"    => nl2br($body),
                "messageTelegram" => $body,
                "messageViber"    => $body,
                "token"           => [$platform => $code],
            ]);
        }

        $tempDir = dirname(__DIR__, 1) . "/public/tempViber";

        if (is_dir($tempDir)) {
            $files = glob($tempDir . "/*");
            $now = time();

            foreach ($files as $file) {
                if (is_file($file) && ($now - filemtime($file) > 86400)) {
                    unlink($file);
                }
            }
        }

        ReturnData::getInstance()->set($mes, ReturnType::MESSAGE, "✅ ", ReturnDirection::USER);
    }
}
